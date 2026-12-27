<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #172B3A;">
            Edit Pengguna Kos Kuki
        </h2>
    </x-slot>

    @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

    <div class="py-8" style="background: #F7F4ED; min-height: 85vh;">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow-sm p-6">

                <h3 class="text-xl font-bold mb-6" style="color: #172B3A;">
                    Perbarui Akun Pengguna
                </h3>

                @if ($errors->any())
                    <div class="p-4 mb-5 rounded-lg bg-red-100 text-red-700">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('user.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-5">

                        <div>
                            <label class="block font-semibold mb-2">Nama Lengkap</label>
                            <input type="text" name="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="w-full border-gray-300 rounded-lg"
                                   required>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Email</label>
                            <input type="email" name="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="w-full border-gray-300 rounded-lg"
                                   required>
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Password Baru (Opsional)</label>
                            <input type="password" name="password"
                                   class="w-full border-gray-300 rounded-lg"
                                   placeholder="Kosongkan jika tidak ingin mengganti password">
                        </div>

                        <div>
                            <label class="block font-semibold mb-2">Hak Akses</label>

                            <select name="role"
                                    class="w-full border-gray-300 rounded-lg"
                                    required>

                                <option value="pemilik" {{ old('role', $user->role) == 'pemilik' ? 'selected' : '' }}>
                                    Pemilik
                                </option>

                                <option value="penjaga" {{ old('role', $user->role) == 'penjaga' ? 'selected' : '' }}>
                                    Penjaga
                                </option>

                                <option value="penghuni" {{ old('role', $user->role) == 'penghuni' ? 'selected' : '' }}>
                                    Penghuni
                                </option>

                                <option value="calon_penghuni" {{ old('role', $user->role) == 'calon_penghuni' ? 'selected' : '' }}>
                                    Calon Penghuni
                                </option>

                            </select>
                        </div>

                    </div>

                    <div class="flex flex-wrap gap-3 mt-7">

                        <button type="submit"
                                class="px-6 py-3 rounded-lg text-white font-semibold"
                                style="background: #172B3A;">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('user.index') }}"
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
