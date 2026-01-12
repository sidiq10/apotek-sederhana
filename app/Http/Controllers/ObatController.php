<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        if (request()->route()->getName() === 'admin.obats.index') {
            $obats = Obat::all();
            return view('admin.obats.index', compact('obats'));
        } else {
            $obats = Obat::with('kategoriObat')->get();
            return view('user.obats.index', compact('obats'));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Obat $obat): View
    {
        return view('user.obats.show', compact('obat'));
    }
}
