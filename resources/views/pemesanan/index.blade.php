<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Pemesanan
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="container">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Pemesanan Kamar</h5>

                    <a href="{{ route('pemesanan.create') }}"
                       class="btn btn-primary">
                        + Tambah Pemesanan
                    </a>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Pemesan</th>
                                    <th>Email</th>
                                    <th>No. HP</th>
                                    <th>Kamar</th>
                                    <th>Tanggal Masuk</th>
                                    <th>Status</th>
                                    <th width="170">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($pemesanans as $pemesanan)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $pemesanan->nama_lengkap }}</td>
                                        <td>{{ $pemesanan->email }}</td>
                                        <td>{{ $pemesanan->no_hp }}</td>
                                        <td>
                                            {{ $pemesanan->kamar->kode_kamar }}
                                            - {{ $pemesanan->kamar->nama_kamar }}
                                        </td>
                                        <td>
                                            {{ \Carbon\Carbon::parse($pemesanan->tanggal_masuk)->format('d-m-Y') }}
                                        </td>
                                        <td>
                                            @if ($pemesanan->status === 'menunggu')
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            @elseif ($pemesanan->status === 'disetujui')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif ($pemesanan->status === 'ditolak')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @else
                                                <span class="badge bg-secondary">Dibatalkan</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('pemesanan.edit', $pemesanan->id) }}"
                                               class="btn btn-sm btn-warning">
                                                Edit
                                            </a>

                                            <form action="{{ route('pemesanan.destroy', $pemesanan->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus pemesanan ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">
                                            Belum ada data pemesanan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <a href="{{ route('dashboard') }}"
               class="btn btn-secondary mt-3">
                Kembali ke Dashboard
            </a>

        </div>
    </div>
</x-app-layout>
