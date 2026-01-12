<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $transaksis = Transaksi::with('order.user')->get();

        return view('admin.transaksis.index', compact('transaksis'));
    }
}
