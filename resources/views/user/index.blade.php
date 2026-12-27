<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight"
            style="color: #172B3A;">
            Manajemen Pengguna Kos Kuki
        </h2>
    </x-slot>

    <div class="py-8" style="background: #F7F4ED; min-height: 85vh;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow-sm p-6">

                <div class="flex justify-between items-center mb-6 flex-wrap gap-3">
                    <div>
                        <h3 class="text-xl font-bold" style="color: #172B3A;">
                            Daftar Pengguna
                        </h3>
                        <p class="text-sm text-gray-500">
                            Kelola akun dan hak akses pengguna Kos Kuki.
                        </p>
                    </div>

                    <a href="{{ route('user.create') }}"
                       class="px-5 py-3 rounded-lg text-white font-semibold"
                       style="background: #172B3A;">
                        + Tambah Pengguna
                    </a>
                </div>

                @if (session('success'))
                    <div class="p-4 mb-5 rounded-lg bg-green-100 text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="p-4 mb-5 rounded-lg bg-red-100 text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead style="background: #172B3A; color: white;">
                            <tr>
                                <th class="p-3">No</th>
                                <th class="p-3">Nama</th>
                                <th class="p-3">Email</th>
                                <th class="p-3">Hak Akses</th>
                                <th class="p-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $user)
                                <tr class="border-b">
                                    <td class="p-3">{{ $loop->iteration }}</td>
                                    <td class="p-3 font-semibold">
                                        {{ $user->name }}
                                    </td>
                                    <td class="p-3">{{ $user->email }}</td>
                                    <td class="p-3">
                                        {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                    </td>
                                    <td class="p-3">
                                        <div class="flex gap-2">
                                            <a href="{{ route('user.edit', $user->id) }}"
                                               class="px-3 py-2 rounded text-white"
                                               style="background: #B9975B;">
                                                Edit
                                            </a>

                                            @if ($user->id !== auth()->id())
                                                <form action="{{ route('user.destroy', $user->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="px-3 py-2 rounded text-white"
                                                            style="background: #B33A3A;">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-6 text-center text-gray-500">
                                        Belum ada data pengguna.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    <a href="{{ route('dashboard') }}"
                       class="px-5 py-3 rounded-lg font-semibold"
                       style="background: #E9DFC9; color: #172B3A;">
                        Kembali ke Dashboard
                    </a>
                </div>

            </div>
        </div>
    </div>

</x-app-layout>
