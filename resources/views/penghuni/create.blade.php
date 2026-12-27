<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight"
            style="color: #172B3A;">
            Tambah Penghuni Kos Kuki
        </h2>
    </x-slot>

    <div class="py-8" style="background: #F7F4ED; min-height: 85vh;">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow-sm p-6">

                <h3 class="text-xl font-bold mb-2"
                    style="color: #172B3A;">
                    Formulir Data Penghuni
                </h3>

                <p class="text-sm text-gray-500 mb-6">
                    Masukkan informasi lengkap calon penghuni kos.
                </p>

                @if ($errors->any())
                    <div class="p-4 mb-5 rounded-lg bg-red-100 text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('penghuni.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <!-- Nama -->
                        <div>
                            <label class="block font-semibold mb-2">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                   name="nama_lengkap"
                                   value="{{ old('nama_lengkap') }}"
                                   class="w-full border-gray-300 rounded-lg"
                                   placeholder="Masukkan nama lengkap"
                                   required>
                        </div>

                        <!-- NIK -->
                        <div>
                            <label class="block font-semibold mb-2">
                                NIK
                            </label>

                            <input type="text"
                                   name="nik"
                                   value="{{ old('nik') }}"
                                   maxlength="16"
                                   class="w-full border-gray-300 rounded-lg"
                                   placeholder="Masukkan 16 digit NIK"
                                   required>
                        </div>

                        <!-- Jenis Kelamin -->
                        <div>
                            <label class="block font-semibold mb-2">
                                Jenis Kelamin
                            </label>

                            <select name="jenis_kelamin"
                                    class="w-full border-gray-300 rounded-lg"
                                    required>
                                <option value="">Pilih jenis kelamin</option>

                                <option value="laki-laki"
                                    {{ old('jenis_kelamin') == 'laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="perempuan"
                                    {{ old('jenis_kelamin') == 'perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                        </div>

                        <!-- No HP -->
                        <div>
                            <label class="block font-semibold mb-2">
                                Nomor HP / WhatsApp
                            </label>

                            <input type="text"
                                   name="no_hp"
                                   value="{{ old('no_hp') }}"
                                   class="w-full border-gray-300 rounded-lg"
                                   placeholder="Contoh: 081234567890"
                                   required>
                        </div>

                        <!-- Kamar -->
                        <div>
                            <label class="block font-semibold mb-2">
                                Pilih Kamar
                            </label>

                            <select name="kamar_id"
                                    class="w-full border-gray-300 rounded-lg"
                                    required>

                                <option value="">Pilih kamar tersedia</option>

                                @foreach ($kamars as $kamar)
                                    <option value="{{ $kamar->id }}"
                                        {{ old('kamar_id') == $kamar->id ? 'selected' : '' }}>
                                        {{ $kamar->kode_kamar }} -
                                        {{ $kamar->nama_kamar }} -
                                        Rp{{ number_format($kamar->harga, 0, ',', '.') }}
                                    </option>
                                @endforeach

                            </select>

                            @if ($kamars->isEmpty())
                                <p class="text-sm text-red-600 mt-2">
                                    Tidak ada kamar tersedia saat ini.
                                </p>
                            @endif
                        </div>

                        <!-- Tanggal Masuk -->
                        <div>
                            <label class="block font-semibold mb-2">
                                Tanggal Masuk
                            </label>

                            <input type="date"
                                   name="tanggal_masuk"
                                   value="{{ old('tanggal_masuk') }}"
                                   class="w-full border-gray-300 rounded-lg"
                                   required>
                        </div>

                        <!-- Tanggal Keluar -->
                        <div>
                            <label class="block font-semibold mb-2">
                                Tanggal Keluar (Opsional)
                            </label>

                            <input type="date"
                                   name="tanggal_keluar"
                                   value="{{ old('tanggal_keluar') }}"
                                   class="w-full border-gray-300 rounded-lg">
                        </div>

                    </div>

                    <!-- Alamat -->
                    <div class="mt-5">
                        <label class="block font-semibold mb-2">
                            Alamat Lengkap
                        </label>

                        <textarea name="alamat"
                                  rows="3"
                                  class="w-full border-gray-300 rounded-lg"
                                  placeholder="Masukkan alamat lengkap"
                                  required>{{ old('alamat') }}</textarea>
                    </div>

                    <!-- Tombol -->
                    <div class="flex flex-wrap gap-3 mt-7">

                        <button type="submit"
                                class="px-6 py-3 rounded-lg text-white font-semibold"
                                style="background: #172B3A;">
                            Simpan Penghuni
                        </button>

                        <a href="{{ route('penghuni.index') }}"
                           class="px-6 py-3 rounded-lg font-semibold"
                           style="background: #E9DFC9; color: #172B3A;">
                            Kembali
                        </a>

                    </div>

                </form>

            </div>
        </div>
    </div>

</x-app-layout>
