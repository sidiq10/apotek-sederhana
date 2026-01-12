<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        if (request()->route()->getName() === 'admin.orders.index') {
            $orders = Order::with('user')->paginate(10);
            return view('admin.orders.index', compact('orders'));
        } else {
            $orders = Order::where('user_id', auth()->id())->paginate(10);
            return view('user.orders.index', compact('orders'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $obat = null;
        if ($request->has('obat_id')) {
            $obat = Obat::find($request->obat_id);
        }
        return view('user.orders.create', compact('obat'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'obat_id' => 'required|exists:obats,id',
            'quantity' => 'required|integer|min:1',
            'alamat_pengiriman' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        $obat = Obat::find($request->obat_id);

        if ($obat->stok < $request->quantity) {
            return back()->withErrors(['quantity' => 'Stok tidak mencukupi.']);
        }

        $harga_satuan = $obat->harga;
        $subtotal = $harga_satuan * $request->quantity;

        $order = Order::create([
            'user_id' => auth()->id(),
            'total_harga' => $subtotal,
            'alamat_pengiriman' => $request->alamat_pengiriman,
            'catatan' => $request->catatan,
            'status' => 'pending',
        ]);

        OrderDetail::create([
            'order_id' => $order->id,
            'obat_id' => $obat->id,
            'quantity' => $request->quantity,
            'harga_satuan' => $harga_satuan,
            'subtotal' => $subtotal,
        ]);

        // Update stok
        $obat->decrement('stok', $request->quantity);

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order): View
    {
        if (request()->route()->getName() === 'admin.orders.show') {
            // Admin can view any order
            $order->load('user', 'orderDetails.obat');
            return view('admin.orders.show', compact('order'));
        } else {
            // Ensure user can only view their own orders
            if ($order->user_id !== auth()->id()) {
                abort(403);
            }
            return view('user.orders.show', compact('order'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order): View
    {
        // Only admin can edit orders
        if (request()->route()->getName() !== 'admin.orders.edit') {
            abort(403);
        }

        return view('admin.orders.edit', compact('order'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order): RedirectResponse
    {
        // Only admin can update orders
        if (request()->route()->getName() !== 'admin.orders.update') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,confirmed,shipped,delivered,cancelled',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order): RedirectResponse
    {
        // Only admin can delete orders
        if (request()->route()->getName() !== 'admin.orders.destroy') {
            abort(403);
        }

        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}
