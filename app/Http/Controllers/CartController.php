<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::where('user_id', Auth::id())->with('obat')->get();
        return view('user.carts.index', compact('carts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'obat_id' => 'required|exists:obats,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $obat = Obat::find($request->obat_id);
        if ($request->quantity > $obat->stok) {
            return back()->withErrors(['quantity' => 'Quantity exceeds available stock.']);
        }

        // Check if item already in cart, update quantity if so
        $cart = Cart::where('user_id', Auth::id())->where('obat_id', $request->obat_id)->first();
        if ($cart) {
            $cart->quantity += $request->quantity;
            $cart->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'obat_id' => $request->obat_id,
                'quantity' => $request->quantity,
            ]);
        }

        return back()->with('success', 'Item added to cart successfully.');
    }
}
