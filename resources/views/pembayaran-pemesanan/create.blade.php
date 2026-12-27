<x-app-layout>
    <div class="py-5" style="background:#F7F4ED;min-height:85vh;">
        <div class="container" style="max-width:850px;">

            <div class="mb-4">
                <h2 style="color:#172B3A;font-weight:700;">
                    Pembayaran Uang Pemesanan
                </h2>
                <p class="text-muted">
                    Selesaikan pembayaran untuk melanjutkan proses pemesanan kamar.
                </p>
            </div>

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 style="color:#172B3A;">Informasi Pemesanan</h5>
                    <hr>

                    <p>Nama: <strong>{{ $pemesanan->nama_lengkap }}</strong></p>
                    <p>Kamar: <strong>{{ $pemesanan->kamar->kode_kamar }}</strong></p>
                    <p>Tanggal masuk: <strong>{{ $pemesanan->tanggal_masuk }}</strong></p>

                    <div class="p-3 rounded" style="background:#F1EBDD;">
                        <small class="text-muted">Total pembayaran pemesanan</small>
                        <h3 style="color:#172B3A;font-weight:700;">
                            Rp100.000
                        </h3>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 style="color:#172B3A;">Pilih Metode Pembayaran</h5>
                    <hr>

                    <form action="{{ route('pemesanan.pembayaran.store', $pemesanan->id) }}"
                          method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Metode pembayaran</label>

                            <select name="metode" id="metode"
                                    class="form-select" required>
                                <option value="">-- Pilih metode --</option>
                                <option value="tunai" {{ old('metode') == 'tunai' ? 'selected' : '' }}>
                                    Tunai
                                </option>
                                <option value="non_tunai" {{ old('metode') == 'non_tunai' ? 'selected' : '' }}>
                                    Transfer bank
                                </option>
                            </select>

                            @error('metode')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div id="informasiTunai" class="alert alert-warning" style="display:none;">
                            <strong>Pembayaran tunai</strong>
                            <p class="mb-0">
                                Silakan serahkan uang tunai kepada pemilik kos.
                                Pembayaran menunggu konfirmasi pemilik.
                            </p>
                        </div>

                        <div id="informasiTransfer" class="p-3 rounded mb-3"
                             style="background:#F1EBDD;display:none;">
                            <strong>Informasi rekening tujuan</strong>
                            <p class="mb-1">Bank: BRI</p>
                            <p class="mb-1">Nomor rekening: 112233445566</p>
                            <p class="mb-0">Atas nama: KUKI MARPAUNG</p>
                        </div>

                        <div id="unggahBukti" class="mb-3" style="display:none;">
                            <label class="form-label fw-semibold">
                                Unggah bukti transfer
                            </label>
                            <input type="file" name="bukti_transfer"
                                   class="form-control" accept="image/png,image/jpeg">

                            <small class="text-muted">
                                Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                            </small>

                            @error('bukti_transfer')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Catatan (opsional)
                            </label>
                            <textarea name="catatan" class="form-control"
                                      rows="3">{{ old('catatan') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-dark px-4">
                            Kirim Pembayaran
                        </button>

                        <a href="{{ route('dashboard') }}"
                           class="btn btn-outline-secondary px-4">
                            Kembali
                        </a>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script>
        const metode = document.getElementById('metode');
        const tunai = document.getElementById('informasiTunai');
        const transfer = document.getElementById('informasiTransfer');
        const bukti = document.getElementById('unggahBukti');
        const inputBukti = document.querySelector('[name="bukti_transfer"]');

        function tampilkanMetode() {
            tunai.style.display = metode.value === 'tunai' ? 'block' : 'none';
            transfer.style.display = metode.value === 'non_tunai' ? 'block' : 'none';
            bukti.style.display = metode.value === 'non_tunai' ? 'block' : 'none';
            inputBukti.required = metode.value === 'non_tunai';
        }

        metode.addEventListener('change', tampilkanMetode);
        tampilkanMetode();
    </script>
</x-app-layout>
