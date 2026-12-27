<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Kamar Kos Kuki
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            Daftar Kamar
                        </h3>
                        <p class="text-sm text-gray-500">
                            Kelola informasi dan status kamar kos.
                        </p>
                    </div>

                    <a href="{{ route('kamar.create') }}"
                       class="px-4 py-2 rounded text-white"
                       style="background-color: #172B3A;">
                        + Tambah Kamar
                    </a>
                </div>

                @if (session('success'))
                    <div class="mb-4 p-3 rounded bg-green-100 text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead style="background-color: #172B3A; color: white;">
                            <tr>
                                <th class="p-3">No</th>
                                <th class="p-3">Kode</th>
                                <th class="p-3">Nama Kamar</th>
                                <th class="p-3">Harga</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($kamars as $kamar)
                                <tr class="border-b">
                                    <td class="p-3">{{ $loop->iteration }}</td>
                                    <td class="p-3 font-semibold">
                                        {{ $kamar->kode_kamar }}
                                    </td>
                                    <td class="p-3">{{ $kamar->nama_kamar }}</td>
                                    <td class="p-3">
                                        Rp{{ number_format($kamar->harga, 0, ',', '.') }}
                                    </td>
                                    <td class="p-3">
                                        {{ ucfirst($kamar->status) }}
                                    </td>
                                    <td class="p-3">
                                        <div class="flex gap-2">
                                            <a href="{{ route('kamar.edit', $kamar->id) }}"
                                               class="text-blue-600 font-semibold">
                                                Edit
                                            </a>

                                            <form action="{{ route('kamar.destroy', $kamar->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-red-600 font-semibold">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-4 text-center">
                                        Belum ada data kamar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <p class="mt-4 text-sm text-gray-500">
                    Total kamar: {{ $kamars->count() }}
                </p>

            </div>
        </div>
    </div>
</x-app-layout>
