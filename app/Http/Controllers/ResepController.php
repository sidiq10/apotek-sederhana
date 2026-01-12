<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ResepController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $reseps = Resep::with('user')->latest()->get();

        return view('admin.reseps.index', compact('reseps'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('reseps.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'gambar_resep' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'catatan' => 'nullable|string',
        ]);

        $path = $request->file('gambar_resep')->store('reseps', 'public');

        Resep::create([
            'user_id' => auth()->id(),
            'gambar_resep' => $path,
            'catatan' => $request->catatan,
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Resep berhasil diupload.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Resep $resep): View
    {
        $resep->load('user');
        return view('admin.reseps.show', compact('resep'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Resep $resep): View
    {
        return view('admin.reseps.edit', compact('resep'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Resep $resep): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'catatan' => 'nullable|string',
        ]);

        $resep->update([
            'status' => $request->status,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('admin.reseps.index')->with('success', 'Status resep berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Resep $resep): RedirectResponse
    {
        // Delete the image file if it exists
        if ($resep->gambar_resep && \Storage::disk('public')->exists($resep->gambar_resep)) {
            \Storage::disk('public')->delete($resep->gambar_resep);
        }

        $resep->delete();

        return redirect()->route('admin.reseps.index')->with('success', 'Resep berhasil dihapus.');
    }
}
