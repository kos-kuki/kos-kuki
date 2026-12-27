<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pembayaran - Kos Kuki</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #F7F4ED;">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 style="color: #172B3A;">Manajemen Pembayaran</h2>
            <p class="text-muted">Daftar pembayaran tagihan penghuni Kos Kuki.</p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="btn text-white"
           style="background-color: #172B3A;">
            Kembali ke Dashboard
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead style="background-color: #172B3A; color: white;">
                        <tr>
                            <th>No.</th>
                            <th>Penghuni</th>
                            <th>Kode Tagihan</th>
                            <th>Metode</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Tanggal Dibayar</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pembayarans as $pembayaran)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    {{ $pembayaran->tagihan->penghuni->nama_lengkap ?? '-' }}
                                </td>
                                <td>
                                    {{ $pembayaran->tagihan->kode_tagihan ?? '-' }}
                                </td>
                                <td>
                                    {{ ucfirst(str_replace('_', ' ', $pembayaran->metode)) }}
                                </td>
                                <td>
                                    Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if ($pembayaran->status === 'terkonfirmasi')
                                        <span class="badge bg-success">Terkonfirmasi</span>
                                    @elseif ($pembayaran->status === 'ditolak')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $pembayaran->tanggal_dibayar
                                        ? \Carbon\Carbon::parse($pembayaran->tanggal_dibayar)->format('d-m-Y H:i')
                                        : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada data pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>