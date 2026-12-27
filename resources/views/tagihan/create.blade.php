<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Tagihan - Kos Kuki</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #F7F4ED;">

<div class="container py-5">

    <div class="card border-0 shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-body p-4">

            <h2 class="mb-4" style="color: #172B3A;">Buat Tagihan Bulanan</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('tagihan.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Penghuni</label>
                    <select name="penghuni_id" class="form-select" required>
                        <option value="">-- Pilih Penghuni --</option>

                        @foreach ($penghunis as $penghuni)
                            <option value="{{ $penghuni->id }}"
                                {{ old('penghuni_id') == $penghuni->id ? 'selected' : '' }}>
                                {{ $penghuni->nama_lengkap }}
                                - {{ $penghuni->kamar->nomor_kamar ?? 'Tanpa kamar' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Bulan</label>
                        <select name="bulan" class="form-select" required>
                            <option value="">-- Pilih Bulan --</option>
                            @foreach ([
                                'Januari', 'Februari', 'Maret', 'April',
                                'Mei', 'Juni', 'Juli', 'Agustus',
                                'September', 'Oktober', 'November', 'Desember'
                            ] as $bulan)
                                <option value="{{ $bulan }}" {{ old('bulan') == $bulan ? 'selected' : '' }}>
                                    {{ $bulan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tahun</label>
                        <input type="number" name="tahun" class="form-control"
                               value="{{ old('tahun', date('Y')) }}"
                               min="2020" max="2100" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Tagihan (Rp)</label>
                    <input type="number" name="jumlah_tagihan" class="form-control"
                           value="{{ old('jumlah_tagihan') }}"
                           min="1" step="1000" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Terbit</label>
                        <input type="date" name="tanggal_terbit" class="form-control"
                               value="{{ old('tanggal_terbit', date('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Jatuh Tempo</label>
                        <input type="date" name="tanggal_jatuh_tempo" class="form-control"
                               value="{{ old('tanggal_jatuh_tempo') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan (Opsional)</label>
                    <textarea name="catatan" class="form-control" rows="3">{{ old('catatan') }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn text-white"
                            style="background-color: #172B3A;">
                        Simpan Tagihan
                    </button>

                    <a href="{{ route('tagihan.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>