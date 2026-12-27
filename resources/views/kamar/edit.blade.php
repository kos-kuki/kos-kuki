<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Kamar Kos Kuki
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-lg font-bold mb-6">
                    Form Edit Kamar
                </h3>

                <form action="{{ route('kamar.update', $kamar->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Kode Kamar</label>
                        <input type="text" name="kode_kamar"
                               value="{{ old('kode_kamar', $kamar->kode_kamar) }}"
                               class="w-full border-gray-300 rounded-md"
                               required>
                        @error('kode_kamar')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Nama Kamar</label>
                        <input type="text" name="nama_kamar"
                               value="{{ old('nama_kamar', $kamar->nama_kamar) }}"
                               class="w-full border-gray-300 rounded-md"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Deskripsi</label>
                        <textarea name="deskripsi"
                                  class="w-full border-gray-300 rounded-md"
                                  rows="3">{{ old('deskripsi', $kamar->deskripsi) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Harga Sewa per Bulan (Rp)</label>
                        <input type="number" name="harga"
                               value="{{ old('harga', $kamar->harga) }}"
                               min="0"
                               class="w-full border-gray-300 rounded-md"
                               required>
                        @error('harga')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium mb-2">Status Kamar</label>
                        <select name="status"
                                class="w-full border-gray-300 rounded-md"
                                required>
                            @foreach (['tersedia', 'dipesan', 'terisi', 'perbaikan'] as $status)
                                <option value="{{ $status }}"
                                    {{ old('status', $kamar->status) == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-5 py-2 text-white rounded"
                                style="background-color: #172B3A;">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('kamar.index') }}"
                           class="px-5 py-2 rounded"
                           style="background-color: #E9DFC9;">
                            Kembali
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
