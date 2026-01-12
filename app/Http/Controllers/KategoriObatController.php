<?php

namespace App\Http\Controllers;

use App\Models\KategoriObat;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class KategoriObatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $kategoriObats = KategoriObat::all();

        return view('admin.kategori-obats.index', compact('kategoriObats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.kategori-obats.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_obats,nama_kategori',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        KategoriObat::create([
            'nama_kategori' => $request->nama_kategori,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('admin.kategori-obats.index')
            ->with('success', 'Kategori obat berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(KategoriObat $kategoriObat): View
    {
        return view('admin.kategori-obats.show', compact('kategoriObat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KategoriObat $kategoriObat): View
    {
        return view('admin.kategori-obats.edit', compact('kategoriObat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KategoriObat $kategoriObat): RedirectResponse
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_obats,nama_kategori,' . $kategoriObat->id,
        ]);

        $kategoriObat->update([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->route('admin.kategori-obats.index')
            ->with('success', 'Kategori obat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KategoriObat $kategoriObat): RedirectResponse
    {
        $kategoriObat->delete();

        return redirect()->route('admin.kategori-obats.index')
            ->with('success', 'Kategori obat berhasil dihapus.');
    }
}
