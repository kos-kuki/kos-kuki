<x-app-layout>
    <div class="py-5" style="background:#F7F4ED;min-height:85vh;">
        <div class="container" style="max-width:1200px;">

            <div class="mb-4">
                <h2 style="color:#172B3A;font-weight:700;">
                    Verifikasi Pembayaran Pemesanan
                </h2>
                <p class="text-muted">
                    Kelola pembayaran uang pemesanan kamar calon penghuni.
                </p>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead style="background:#F1EBDD;">
                                <tr>
                                    <th>No.</th>
                                    <th>Calon Penghuni</th>
                                    <th>Kamar</th>
                                    <th>Metode</th>
                                    <th>Nominal</th>
                                    <th>Bukti Transfer</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($pembayarans as $pembayaran)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ $pembayaran->pemesanan->nama_lengkap ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $pembayaran->pemesanan->kamar->kode_kamar ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $pembayaran->metode === 'tunai' ? 'Tunai' : 'Transfer' }}
                                        </td>

                                        <td>
                                            Rp{{ number_format($pembayaran->nominal, 0, ',', '.') }}
                                        </td>

                                        <td>
                                            @if($pembayaran->bukti_transfer)
                                                <a href="{{ asset('storage/'.$pembayaran->bukti_transfer) }}"
                                                   target="_blank"
                                                   class="btn btn-sm btn-outline-primary">
                                                    Lihat Bukti
                                                </a>
                                            @else
                                                <span class="text-muted">Tidak ada</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($pembayaran->status === 'menunggu')
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            @elseif($pembayaran->status === 'terkonfirmasi')
                                                <span class="badge bg-success">Terkonfirmasi</span>
                                            @else
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </td>

                                        <td style="min-width:220px;">
                                            @if($pembayaran->status === 'menunggu')
                                                <form action="{{ route('pembayaran-pemesanan.confirm', $pembayaran->id) }}"
                                                      method="POST" enctype="multipart/form-data"
                                                      class="mb-2">
                                                    @csrf

                                                    <label class="form-label small fw-semibold">
                                                        Unggah struk lunas
                                                    </label>

                                                    <input type="file"
                                                           name="struk_lunas"
                                                           class="form-control form-control-sm mb-2"
                                                           accept="image/png,image/jpeg"
                                                           required>

                                                    <button type="submit"
                                                            class="btn btn-sm btn-success w-100">
                                                        Konfirmasi Pembayaran
                                                    </button>
                                                </form>

                                                <form action="{{ route('pembayaran-pemesanan.reject', $pembayaran->id) }}"
                                                      method="POST">
                                                    @csrf

                                                    <input type="text"
                                                           name="catatan"
                                                           class="form-control form-control-sm mb-2"
                                                           placeholder="Alasan penolakan"
                                                           required>

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger w-100">
                                                        Tolak Pembayaran
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted small">
                                                    Sudah diproses
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            Belum ada pembayaran pemesanan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <a href="{{ route('dashboard') }}"
               class="btn btn-outline-secondary mt-3">
                Kembali ke Dashboard
            </a>

        </div>
    </div>
</x-app-layout>
