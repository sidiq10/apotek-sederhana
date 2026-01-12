<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\KategoriObat;
use App\Models\Resep;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display transaction sales report
     */
    public function transaksi(Request $request): View
    {
        $query = Transaksi::with('order.user', 'order.orderDetails');

        // Filter by date range
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->tanggal_sampai);
        }

        // Filter by payment method
        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        $transaksis = $query->orderBy('tanggal_transaksi', 'desc')->get();

        // Calculate totals
        $totalTransaksi = $transaksis->count();
        $totalPenjualan = $transaksis->sum('total_bayar');
        $rataRataPenjualan = $totalTransaksi > 0 ? $totalPenjualan / $totalTransaksi : 0;

        // Group by payment method
        $penjualanByMetode = $transaksis->groupBy('metode_pembayaran')
            ->map(function ($items) {
                return [
                    'total' => $items->sum('total_bayar'),
                    'count' => $items->count(),
                ];
            });

        return view('admin.reports.transaksi', compact(
            'transaksis',
            'totalTransaksi',
            'totalPenjualan',
            'rataRataPenjualan',
            'penjualanByMetode'
        ));
    }

    /**
     * Display category report
     */
    public function kategori(Request $request): View
    {
        $kategoriObats = KategoriObat::withCount('obats')->get();

        // Get sales data per category
        $kategoriSales = [];
        foreach ($kategoriObats as $kategori) {
            $totalPenjualan = Order::with('orderDetails.obat')
                ->get()
                ->flatMap(function ($order) {
                    return $order->orderDetails;
                })
                ->filter(function ($detail) use ($kategori) {
                    return $detail->obat && $detail->obat->kategori_id == $kategori->id;
                })
                ->sum(function ($detail) {
                    return $detail->harga_satuan * $detail->quantity;
                });

            $kategoriSales[$kategori->id] = $totalPenjualan;
        }

        return view('admin.reports.kategori', compact('kategoriObats', 'kategoriSales'));
    }

    /**
     * Display prescription report
     */
    public function resep(Request $request): View
    {
        $query = Resep::with('user');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('created_at', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_sampai);
        }

        $reseps = $query->orderBy('created_at', 'desc')->get();

        // Calculate statistics
        $totalResep = $reseps->count();
        $resepPending = $reseps->where('status', 'pending')->count();
        $resepDiterima = $reseps->where('status', 'diterima')->count();
        $resepDitolak = $reseps->where('status', 'ditolak')->count();

        return view('admin.reports.resep', compact(
            'reseps',
            'totalResep',
            'resepPending',
            'resepDiterima',
            'resepDitolak'
        ));
    }

    /**
     * Export transaction report to CSV
     */
    public function exportTransaksi(Request $request)
    {
        $query = Transaksi::with('order.user');

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        $transaksis = $query->orderBy('tanggal_transaksi', 'desc')->get();

        $filename = 'laporan-transaksi-' . date('Y-m-d-H-i-s') . '.csv';
        $headers = array(
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => "attachment; filename=$filename",
        );

        $callback = function () use ($transaksis) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Pengguna', 'Total Bayar', 'Metode Pembayaran', 'Tanggal Transaksi']);

            foreach ($transaksis as $transaksi) {
                fputcsv($file, [
                    $transaksi->id,
                    $transaksi->order->user->name ?? 'Unknown',
                    $transaksi->total_bayar,
                    $transaksi->metode_pembayaran,
                    $transaksi->tanggal_transaksi,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
