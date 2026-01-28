<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Order;
use App\Models\Transaksi;
use App\Models\KategoriObat;
use App\Models\Resep;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        // Statistics
        $totalObats = Obat::count();
        $totalKategoriObats = KategoriObat::count();
        $totalOrders = Order::count();
        $totalTransaksis = Transaksi::count();
        $totalReseps = Resep::count();
        $pendingReseps = Resep::where('status', 'pending')->count();
        $totalUsers = \App\Models\User::count();

        // Recent activity
        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $recentReseps = Resep::with('user')->latest()->take(5)->get();
        $recentTransaksis = Transaksi::with('order.user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalObats',
            'totalKategoriObats',
            'totalOrders',
            'totalTransaksis',
            'totalReseps',
            'pendingReseps',
            'totalUsers',
            'recentOrders',
            'recentReseps',
            'recentTransaksis'
        ));
    }
}
