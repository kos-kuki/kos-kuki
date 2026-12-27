<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight"
            style="color: #172B3A;">
            Manajemen Penghuni Kos Kuki
        </h2>
    </x-slot>

    <div class="py-8" style="background: #F7F4ED; min-height: 85vh;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow-sm p-6">

                <!-- Judul dan tombol -->
                <div class="flex flex-wrap justify-between items-center gap-4 mb-6">

                    <div>
                        <h3 class="text-xl font-bold"
                            style="color: #172B3A;">
                            Daftar Penghuni
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Kelola informasi penghuni Kos Kuki.
                        </p>
                    </div>

                    <a href="{{ route('penghuni.create') }}"
                       class="px-5 py-3 rounded-lg text-white font-semibold"
                       style="background: #172B3A;">
                        + Tambah Penghuni
                    </a>

                </div>

                <!-- Notifikasi -->
                @if (session('success'))
                    <div class="p-3 mb-5 rounded-lg bg-green-100 text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Pesan kesalahan -->
                @if ($errors->any())
                    <div class="p-3 mb-5 rounded-lg bg-red-100 text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Tabel penghuni -->
                <div class="overflow-x-auto">

                    <table class="w-full text-left text-sm">

                        <thead style="background: #172B3A; color: white;">
                            <tr>
                                <th class="p-4">No</th>
                                <th class="p-4">Nama Penghuni</th>
                                <th class="p-4">NIK</th>
                                <th class="p-4">No. HP</th>
                                <th class="p-4">Kamar</th>
                                <th class="p-4">Tanggal Masuk</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($penghunis as $penghuni)

                                <tr class="border-b hover:bg-gray-50">

                                    <td class="p-4">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="p-4 font-semibold">
                                        {{ $penghuni->nama_lengkap }}
                                    </td>

                                    <td class="p-4">
                                        {{ $penghuni->nik }}
                                    </td>

                                    <td class="p-4">
                                        {{ $penghuni->no_hp }}
                                    </td>

                                    <td class="p-4">
                                        {{ $penghuni->kamar->kode_kamar ?? '-' }}
                                    </td>

                                    <td class="p-4">
                                        {{ \Carbon\Carbon::parse($penghuni->tanggal_masuk)->format('d-m-Y') }}
                                    </td>

                                    <td class="p-4">
                                        @if ($penghuni->status == 'aktif')
                                            <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs bg-gray-100 text-gray-700">
                                                Selesai
                                            </span>
                                        @endif
                                    </td>

                                    <td class="p-4">
                                        <div class="flex gap-3">

                                            <a href="{{ route('penghuni.edit', $penghuni->id) }}"
                                               class="font-semibold text-blue-600">
                                                Edit
                                            </a>

                                            <form action="{{ route('penghuni.destroy', $penghuni->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus data penghuni ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="font-semibold text-red-600">
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="p-6 text-center text-gray-500">
                                        Belum ada data penghuni.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="mt-5 text-sm text-gray-500">
                    Total penghuni: {{ $penghunis->count() }}
                </div>

            </div>

        </div>
    </div>

</x-app-layout>
