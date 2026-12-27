<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    // Menampilkan seluruh pemesanan
    public function index()
    {
        $pemesanans = Pemesanan::with('kamar')
            ->latest()
            ->get();

        return view('pemesanan.index', compact('pemesanans'));
    }

    // Form tambah pemesanan
    public function create()
    {
        $kamars = Kamar::where('status', 'tersedia')->get();

        return view('pemesanan.create', compact('kamars'));
    }

    // Menyimpan pemesanan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'kamar_id' => 'required|exists:kamars,id',
            'tanggal_masuk' => 'required|date|after_or_equal:today',
            'catatan' => 'nullable|string',
        ]);

        $pemesanan = DB::transaction(function () use ($validated) {
            $kamar = Kamar::whereKey($validated['kamar_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($kamar->status !== 'tersedia') {
                return false;
            }

            $validated['status'] = 'menunggu';

            return Pemesanan::create($validated);
        });

        if (!$pemesanan) {
            return back()->withInput()
                ->withErrors([
                    'kamar_id' => 'Kamar sudah tidak tersedia.'
                ]);
        }

        return redirect()->route('pemesanan.index')
            ->with('success', 'Pemesanan berhasil diajukan dan menunggu persetujuan.');
    }

    public function show(Pemesanan $pemesanan)
    {
        return redirect()->route('pemesanan.index');
    }

    // Form edit pemesanan
    public function edit(Pemesanan $pemesanan)
    {
        $kamars = Kamar::where('status', 'tersedia')
            ->orWhere('id', $pemesanan->kamar_id)
            ->get();

        return view('pemesanan.edit', compact('pemesanan', 'kamars'));
    }

    // Memperbarui dan mengatur status pemesanan
    public function update(Request $request, Pemesanan $pemesanan)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'kamar_id' => 'required|exists:kamars,id',
            'tanggal_masuk' => 'required|date',
            'status' => 'required|in:menunggu,disetujui,ditolak,dibatalkan',
            'catatan' => 'nullable|string',
        ]);

        $hasil = DB::transaction(function () use ($validated, $pemesanan) {
            $kamarLamaId = $pemesanan->kamar_id;
            $kamarBaruId = $validated['kamar_id'];

            $idsKamar = collect([$kamarLamaId, $kamarBaruId])
                ->unique()
                ->sort()
                ->values();

            $kamars = Kamar::whereIn('id', $idsKamar)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $kamarBaru = $kamars->get($kamarBaruId);

            if (!$kamarBaru) {
                return false;
            }

            // Cek apakah kamar sudah dipakai penghuni aktif
            $adaPenghuniAktif = DB::table('penghunis')
                ->where('kamar_id', $kamarBaruId)
                ->where('status', 'aktif')
                ->exists();

            if ($validated['status'] === 'disetujui') {
                if ($adaPenghuniAktif) {
                    return false;
                }

                if (
                    $kamarBaru->status !== 'tersedia' &&
                    !(
                        $kamarBaruId === $kamarLamaId &&
                        $pemesanan->status === 'disetujui' &&
                        $kamarBaru->status === 'dipesan'
                    )
                ) {
                    return false;
                }

                // Cegah pemesanan lain disetujui pada kamar yang sama
                $adaPemesananLain = Pemesanan::where('kamar_id', $kamarBaruId)
                    ->where('status', 'disetujui')
                    ->where('id', '!=', $pemesanan->id)
                    ->exists();

                if ($adaPemesananLain) {
                    return false;
                }
            } elseif (
                $kamarBaruId !== $kamarLamaId &&
                $validated['status'] === 'menunggu' &&
                $kamarBaru->status !== 'tersedia'
            ) {
                return false;
            }

            $pemesanan->update($validated);

            // Perbarui status kamar lama dan baru
            foreach ($idsKamar as $id) {
                $kamar = $kamars->get($id);

                $adaPenghuni = DB::table('penghunis')
                    ->where('kamar_id', $id)
                    ->where('status', 'aktif')
                    ->exists();

                $adaBookingDisetujui = Pemesanan::where('kamar_id', $id)
                    ->where('status', 'disetujui')
                    ->exists();

                if ($adaPenghuni) {
                    $status = 'terisi';
                } elseif ($adaBookingDisetujui) {
                    $status = 'dipesan';
                } elseif ($kamar->status === 'terisi' || $kamar->status === 'dipesan') {
                    $status = 'tersedia';
                } else {
                    $status = $kamar->status;
                }

                $kamar->update(['status' => $status]);
            }

            return true;
        });

        if (!$hasil) {
            return back()->withInput()
                ->withErrors([
                    'kamar_id' => 'Kamar tidak tersedia atau sudah memiliki penghuni/pemesanan yang disetujui.'
                ]);
        }

        return redirect()->route('pemesanan.index')
            ->with('success', 'Data pemesanan berhasil diperbarui.');
    }

    // Menghapus pemesanan
    public function destroy(Pemesanan $pemesanan)
    {
        if ($pemesanan->status === 'disetujui') {
            return back()->with('error',
                'Pemesanan yang sudah disetujui tidak dapat dihapus. Ubah statusnya terlebih dahulu.');
        }

        $pemesanan->delete();

        return redirect()->route('pemesanan.index')
            ->with('success', 'Data pemesanan berhasil dihapus.');
    }
}
