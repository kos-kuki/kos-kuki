<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index()
    {
        $kamars = Kamar::latest()->get();

        return view('kamar.index', compact('kamars'));
    }

    public function create()
    {
        return view('kamar.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kamar' => 'required|unique:kamars,kode_kamar',
            'nama_kamar' => 'required',
            'deskripsi' => 'nullable',
            'harga' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,dipesan,terisi,perbaikan',
        ]);

        Kamar::create($validated);

        return redirect()->route('kamar.index')
            ->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function show(Kamar $kamar)
    {
        return view('kamar.show', compact('kamar'));
    }

    public function edit(Kamar $kamar)
    {
        return view('kamar.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'kode_kamar' => 'required|unique:kamars,kode_kamar,' . $kamar->id,
            'nama_kamar' => 'required',
            'deskripsi' => 'nullable',
            'harga' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,dipesan,terisi,perbaikan',
        ]);

        $kamar->update($validated);

        return redirect()->route('kamar.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        $kamar->delete();

        return redirect()->route('kamar.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }
}
