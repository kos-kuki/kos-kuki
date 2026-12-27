<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Pemesanan Kamar
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="container">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Form Edit Pemesanan</h5>
                </div>

                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('pemesanan.update', $pemesanan->id) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text"
                                   name="nama_lengkap"
                                   class="form-control"
                                   value="{{ old('nama_lengkap', $pemesanan->nama_lengkap) }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $pemesanan->email) }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input type="text"
                                   name="no_hp"
                                   class="form-control"
                                   value="{{ old('no_hp', $pemesanan->no_hp) }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3"
                                      required>{{ old('alamat', $pemesanan->alamat) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pilih Kamar</label>
                            <select name="kamar_id" class="form-select" required>
                                @foreach ($kamars as $kamar)
                                    <option value="{{ $kamar->id }}"
                                        {{ old('kamar_id', $pemesanan->kamar_id) == $kamar->id ? 'selected' : '' }}>
                                        {{ $kamar->kode_kamar }} -
                                        {{ $kamar->nama_kamar }} -
                                        Rp{{ number_format($kamar->harga, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Masuk</label>
                            <input type="date"
                                   name="tanggal_masuk"
                                   class="form-control"
                                   value="{{ old('tanggal_masuk', $pemesanan->tanggal_masuk) }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status Pemesanan</label>
                            <select name="status" class="form-select" required>
                                @foreach ([
                                    'menunggu' => 'Menunggu',
                                    'disetujui' => 'Disetujui',
                                    'ditolak' => 'Ditolak',
                                    'dibatalkan' => 'Dibatalkan'
                                ] as $value => $label)
                                    <option value="{{ $value }}"
                                        {{ old('status', $pemesanan->status) === $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan</label>
                            <textarea name="catatan"
                                      class="form-control"
                                      rows="3">{{ old('catatan', $pemesanan->catatan) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('pemesanan.index') }}"
                           class="btn btn-secondary">
                            Kembali
                        </a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
