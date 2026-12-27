<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight"
            style="color: #172B3A;">
            Edit Data Penghuni
        </h2>
    </x-slot>

    <div class="py-8" style="background: #F7F4ED; min-height: 85vh;">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow-sm p-6">

                <h3 class="text-xl font-bold mb-2"
                    style="color: #172B3A;">
                    Formulir Edit Penghuni
                </h3>

                <p class="text-sm text-gray-500 mb-6">
                    Perbarui informasi penghuni Kos Kuki.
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

                <form action="{{ route('penghuni.update', $penghuni->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block font-semibold mb-2">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap"
                                   value="{{ old('nama_lengkap', $penghuni->nama_lengkap) }}"
                                   class="w-full border-gray-300 rounded-lg" required>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">NIK</label>
                            <input type="text" name="nik"
                                   value="{{ old('nik', $penghuni->nik) }}"
                                   maxlength="16"
                                   class="w-full border-gray-300 rounded-lg" required>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Jenis Kelamin</label>
                            <select name="jenis_kelamin"
                                    class="w-full border-gray-300 rounded-lg" required>
                                <option value="laki-laki"
                                    {{ old('jenis_kelamin', $penghuni->jenis_kelamin) == 'laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>

                                <option value="perempuan"
                                    {{ old('jenis_kelamin', $penghuni->jenis_kelamin) == 'perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Nomor HP / WhatsApp</label>
                            <input type="text" name="no_hp"
                                   value="{{ old('no_hp', $penghuni->no_hp) }}"
                                   class="w-full border-gray-300 rounded-lg" required>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Pilih Kamar</label>
                            <select name="kamar_id"
                                    class="w-full border-gray-300 rounded-lg" required>

                                @foreach ($kamars as $kamar)
                                    <option value="{{ $kamar->id }}"
                                        {{ old('kamar_id', $penghuni->kamar_id) == $kamar->id ? 'selected' : '' }}>
                                        {{ $kamar->kode_kamar }} - {{ $kamar->nama_kamar }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk"
                                   value="{{ old('tanggal_masuk', $penghuni->tanggal_masuk) }}"
                                   class="w-full border-gray-300 rounded-lg" required>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Tanggal Keluar</label>
                            <input type="date" name="tanggal_keluar"
                                   value="{{ old('tanggal_keluar', $penghuni->tanggal_keluar) }}"
                                   class="w-full border-gray-300 rounded-lg">
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Status Penghuni</label>
                            <select name="status"
                                    class="w-full border-gray-300 rounded-lg" required>
                                <option value="aktif"
                                    {{ old('status', $penghuni->status) == 'aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>

                                <option value="selesai"
                                    {{ old('status', $penghuni->status) == 'selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>
                            </select>
                        </div>

                    </div>

                    <div class="mt-5">
                        <label class="block font-semibold mb-2">Alamat Lengkap</label>
                        <textarea name="alamat" rows="3"
                                  class="w-full border-gray-300 rounded-lg"
                                  required>{{ old('alamat', $penghuni->alamat) }}</textarea>
                    </div>

                    <div class="flex flex-wrap gap-3 mt-7">

                        <button type="submit"
                                class="px-6 py-3 rounded-lg text-white font-semibold"
                                style="background: #172B3A;">
                            Simpan Perubahan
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
