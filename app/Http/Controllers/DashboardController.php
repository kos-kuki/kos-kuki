<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Pemesanan;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $role = auth()->user()->role;

        $data = [];

        if ($role === 'pemilik' || $role === 'penjaga') {
            $data = [
                'totalKamar' => Kamar::count(),
                'kamarTersedia' => Kamar::where('status', 'tersedia')->count(),
                'kamarDipesan' => Kamar::where('status', 'dipesan')->count(),
                'kamarTerisi' => Kamar::where('status', 'terisi')->count(),
                'totalPenghuni' => Penghuni::where('status', 'aktif')->count(),
                'totalPemesanan' => Pemesanan::count(),
                'pemesananMenunggu' => Pemesanan::where('status', 'menunggu')->count(),
                'totalTagihan' => Tagihan::count(),
                'tagihanBelumDibayar' => Tagihan::where('status', 'belum_dibayar')->count(),
                'pembayaranMenunggu' => Pembayaran::where('status', 'menunggu')->count(),
            ];
        }

        if ($role === 'penghuni') {
            $penghuni = Penghuni::where('nik', auth()->user()->nik ?? null)->first();

            $data = [
                'penghuni' => $penghuni,
                'tagihan' => $penghuni
                    ? Tagihan::where('penghuni_id', $penghuni->id)->latest()->get()
                    : collect(),
            ];
        }

        if ($role === 'calon_penghuni') {
            $data = [
                'pemesananSaya' => Pemesanan::where('user_id', auth()->id())
                    ->with('kamar')
                    ->latest()
                    ->get(),
                'kamarTersedia' => Kamar::where('status', 'tersedia')->count(),
            ];
        }

        return view('dashboard', compact('role', 'data'));
    }
}