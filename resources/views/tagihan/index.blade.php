<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tagihan - Kos Kuki</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #F7F4ED;">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 style="color: #172B3A;">Manajemen Tagihan</h2>
            <p class="text-muted">Kelola tagihan bulanan penghuni Kos Kuki.</p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="btn text-white"
           style="background-color: #172B3A;">
            Kembali
        </a>
    </div>

    <div class="mb-4">
        <a href="{{ route('tagihan.create') }}"
           class="btn text-white"
           style="background-color: #172B3A;">
            + Buat Tagihan
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Tagihan</th>
                        <th>Nama Penghuni</th>
                        <th>Kamar</th>
                        <th>Periode</th>
                        <th>Jumlah</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tagihans as $tagihan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $tagihan->kode_tagihan }}</td>
                            <td>{{ $tagihan->penghuni->nama_lengkap ?? '-' }}</td>
                            <td>{{ $tagihan->penghuni->kamar->nomor_kamar ?? '-' }}</td>
                            <td>{{ $tagihan->bulan }} {{ $tagihan->tahun }}</td>
                            <td>Rp {{ number_format($tagihan->jumlah_tagihan, 0, ',', '.') }}</td>
                            <td>{{ \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo)->format('d-m-Y') }}</td>
                            <td>
                                @if ($tagihan->status == 'lunas')
                                    <span class="badge bg-success">Lunas</span>
                                @elseif ($tagihan->status == 'menunggu_konfirmasi')
                                    <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                                @elseif ($tagihan->status == 'ditolak')
                                    <span class="badge bg-danger">Ditolak</span>
                                @else
                                    <span class="badge bg-secondary">Belum Dibayar</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Belum ada tagihan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>