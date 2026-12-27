<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\Penghuni;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TagihanController extends Controller
{
    public function index()
    {
        $tagihans = Tagihan::with([
            'penghuni.kamar',
            'pembayarans'
        ])->latest()->get();

        return view('tagihan.index', compact('tagihans'));
    }

    public function create()
    {
        $penghunis = Penghuni::with('kamar')
            ->where('status', 'aktif')
            ->get();

        return view('tagihan.create', compact('penghunis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'penghuni_id' => [
                'required',
                'exists:penghunis,id',
            ],
            'bulan' => [
                'required',
                Rule::in([
                    'Januari', 'Februari', 'Maret', 'April',
                    'Mei', 'Juni', 'Juli', 'Agustus',
                    'September', 'Oktober', 'November', 'Desember'
                ]),
            ],
            'tahun' => 'required|integer|min:2020|max:2100',
            'jumlah_tagihan' => 'required|numeric|min:1',
            'tanggal_terbit' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_terbit',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $penghuni = Penghuni::with('kamar')
            ->where('status', 'aktif')
            ->findOrFail($validated['penghuni_id']);

        $sudahAda = Tagihan::where('penghuni_id', $penghuni->id)
            ->where('bulan', $validated['bulan'])
            ->where('tahun', $validated['tahun'])
            ->exists();

        if ($sudahAda) {
            return back()
                ->withInput()
                ->withErrors([
                    'penghuni_id' => 'Tagihan untuk penghuni dan periode tersebut sudah ada.'
                ]);
        }

        Tagihan::create([
            'penghuni_id' => $penghuni->id,
            'kode_tagihan' => 'INV-' . strtoupper(Str::random(10)),
            'bulan' => $validated['bulan'],
            'tahun' => $validated['tahun'],
            'jumlah_tagihan' => $validated['jumlah_tagihan'],
            'tanggal_terbit' => $validated['tanggal_terbit'],
            'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
            'status' => 'belum_dibayar',
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()
            ->route('tagihan.index')
            ->with('success', 'Tagihan berhasil dibuat.');
    }
}