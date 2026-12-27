<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayarans = Pembayaran::with([
            'tagihan.penghuni',
            'petugasKonfirmasi'
        ])->latest()->get();

        return view('pembayaran.index', compact('pembayarans'));
    }
}