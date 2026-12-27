<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\PembayaranPemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PembayaranPemesananController extends Controller
{
    // Menampilkan daftar pembayaran uang pemesanan
    public function index(): View
    {
        $pembayarans = PembayaranPemesanan::with([
            'pemesanan.kamar',
            'petugasKonfirmasi'
        ])->latest()->get();

        return view('pembayaran-pemesanan.index', compact('pembayarans'));
    }

    // Menampilkan formulir pembayaran calon penghuni
    public function create(Pemesanan $pemesanan): View
    {
        abort_unless($pemesanan->user_id === auth()->id(), 403);

        $pemesanan->load('kamar');

        $pembayaran = $pemesanan->pembayaranPemesanans()->latest()->first();

        if ($pembayaran && $pembayaran->status !== 'ditolak') {
            return redirect()->route('dashboard')
                ->with('error', 'Pembayaran pemesanan sudah dibuat.');
        }

        return view('pembayaran-pemesanan.create', compact('pemesanan'));
    }

    // Menyimpan pembayaran calon penghuni
    public function store(Request $request, Pemesanan $pemesanan): RedirectResponse
    {
        abort_unless($pemesanan->user_id === auth()->id(), 403);

        $request->validate([
            'metode' => ['required', 'in:tunai,non_tunai'],
            'bukti_transfer' => [
                'required_if:metode,non_tunai',
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'metode.required' => 'Silakan pilih metode pembayaran.',
            'bukti_transfer.required_if' => 'Bukti transfer wajib diunggah.',
            'bukti_transfer.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti_transfer.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($pemesanan->status !== 'menunggu') {
            return back()->with('error', 'Pemesanan tidak dapat dibayar pada status ini.');
        }

        $pembayaranLama = $pemesanan->pembayaranPemesanans()
            ->where('status', '!=', 'ditolak')
            ->exists();

        if ($pembayaranLama) {
            return back()->with('error', 'Pembayaran sudah pernah diajukan.');
        }

        $bukti = null;

        if ($request->hasFile('bukti_transfer')) {
            $bukti = $request->file('bukti_transfer')
                ->store('bukti-pembayaran-pemesanan', 'public');
        }

        $pemesanan->pembayaranPemesanans()->create([
            'metode' => $request->metode,
            'nominal' => 100000,
            'status' => 'menunggu',
            'bukti_transfer' => $bukti,
            'catatan' => $request->catatan,
        ]);

        $pemesanan->update([
            'status_pembayaran' => 'menunggu_konfirmasi',
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Pembayaran berhasil diajukan dan menunggu konfirmasi pemilik.');
    }

    // Pemilik mengonfirmasi pembayaran
    public function confirm(Request $request, PembayaranPemesanan $pembayaranPemesanan): RedirectResponse
    {
        $request->validate([
            'struk_lunas' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'struk_lunas.required' => 'Unggah struk pembayaran lunas.',
            'struk_lunas.image' => 'Struk harus berupa gambar.',
            'struk_lunas.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        if ($pembayaranPemesanan->status !== 'menunggu') {
            return back()->with('error', 'Pembayaran ini sudah diproses.');
        }

        $struk = $request->file('struk_lunas')
            ->store('struk-pembayaran-pemesanan', 'public');

        DB::transaction(function () use ($pembayaranPemesanan, $struk) {
            $pembayaran = PembayaranPemesanan::whereKey($pembayaranPemesanan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pembayaran->status !== 'menunggu') {
                abort(409, 'Pembayaran sudah diproses.');
            }

            $pembayaran->update([
                'status' => 'terkonfirmasi',
                'struk_lunas' => $struk,
                'dikonfirmasi_oleh' => auth()->id(),
                'tanggal_dibayar' => now(),
            ]);

            $pembayaran->pemesanan()->update([
                'status_pembayaran' => 'lunas',
                'tanggal_konfirmasi_pembayaran' => now(),
            ]);
        });

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    // Pemilik menolak pembayaran
    public function reject(Request $request, PembayaranPemesanan $pembayaranPemesanan): RedirectResponse
    {
        $request->validate([
            'catatan' => ['required', 'string', 'max:1000'],
        ]);

        if ($pembayaranPemesanan->status !== 'menunggu') {
            return back()->with('error', 'Pembayaran ini sudah diproses.');
        }

        DB::transaction(function () use ($pembayaranPemesanan, $request) {
            $pembayaran = PembayaranPemesanan::whereKey($pembayaranPemesanan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pembayaran->status !== 'menunggu') {
                abort(409, 'Pembayaran sudah diproses.');
            }

            $pembayaran->update([
                'status' => 'ditolak',
                'catatan' => $request->catatan,
                'dikonfirmasi_oleh' => auth()->id(),
            ]);

            $pembayaran->pemesanan()->update([
                'status_pembayaran' => 'ditolak',
            ]);
        });

        return back()->with('success', 'Pembayaran berhasil ditolak.');
    }
}
