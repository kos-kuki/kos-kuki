<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenghuniController extends Controller
{
    public function index()
    {
        $penghunis = Penghuni::with('kamar')->latest()->get();

        return view('penghuni.index', compact('penghunis'));
    }

    public function create()
    {
        $kamars = Kamar::where('status', 'tersedia')->get();

        return view('penghuni.create', compact('kamars'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => 'required|string|unique:penghunis,nik',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'kamar_id' => 'required|exists:kamars,id',
            'tanggal_masuk' => 'required|date',
            'tanggal_keluar' => 'nullable|date|after_or_equal:tanggal_masuk',
        ]);

        $kamar = Kamar::findOrFail($validated['kamar_id']);

        if ($kamar->status !== 'tersedia') {
            return back()->withInput()
                ->withErrors(['kamar_id' => 'Kamar tidak tersedia.']);
        }

        $validated['status'] = 'aktif';

        Penghuni::create($validated);
        $kamar->update(['status' => 'terisi']);

        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil ditambahkan.');
    }

    public function show(Penghuni $penghuni)
    {
        return redirect()->route('penghuni.index');
    }

    public function edit(Penghuni $penghuni)
    {
        $kamars = Kamar::where('status', 'tersedia')
            ->orWhere('id', $penghuni->kamar_id)
            ->get();

        return view('penghuni.edit', compact('penghuni', 'kamars'));
    }

    public function update(Request $request, Penghuni $penghuni)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik' => [
                'required',
                'string',
                Rule::unique('penghunis', 'nik')->ignore($penghuni->id),
            ],
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'kamar_id' => 'required|exists:kamars,id',
            'tanggal_masuk' => 'required|date',
            'tanggal_keluar' => 'nullable|date|after_or_equal:tanggal_masuk',
            'status' => 'required|in:aktif,selesai',
        ]);

        $kamarLama = $penghuni->kamar;
        $kamarBaru = Kamar::findOrFail($validated['kamar_id']);

        if (
            $validated['status'] === 'aktif' &&
            $kamarBaru->status !== 'tersedia' &&
            $kamarBaru->id !== $kamarLama->id
        ) {
            return back()->withInput()
                ->withErrors(['kamar_id' => 'Kamar tidak tersedia.']);
        }

        $penghuni->update($validated);

        $daftarKamar = collect([$kamarLama, $kamarBaru])->unique('id');

        foreach ($daftarKamar as $kamar) {
            $adaPenghuniAktif = Penghuni::where('kamar_id', $kamar->id)
                ->where('status', 'aktif')
                ->exists();

            if ($adaPenghuniAktif) {
                $kamar->update(['status' => 'terisi']);
            } elseif ($kamar->status === 'terisi') {
                $kamar->update(['status' => 'tersedia']);
            }
        }

        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil diperbarui.');
    }

    public function destroy(Penghuni $penghuni)
    {
        if ($penghuni->status === 'aktif') {
            $penghuni->kamar->update(['status' => 'tersedia']);
        }

        $penghuni->delete();

        return redirect()->route('penghuni.index')
            ->with('success', 'Data penghuni berhasil dihapus.');
    }
}
