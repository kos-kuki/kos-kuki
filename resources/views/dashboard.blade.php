<x-app-layout>
    <style>
        .kuki-dashboard {
            background: #F7F4ED;
            min-height: 88vh;
            padding: 35px 0 55px;
        }

        .kuki-container {
            max-width: 1250px;
            margin: auto;
            padding: 0 24px;
        }

        .kuki-hero {
            background: linear-gradient(120deg, #172B3A, #29495A);
            color: white;
            padding: 32px;
            border-radius: 18px;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .kuki-hero h2 {
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .kuki-hero p {
            color: #E9DFC9;
            margin: 0;
        }

        .kuki-accent {
            width: 65px;
            height: 4px;
            background: #B9975B;
            border-radius: 10px;
            margin-bottom: 17px;
        }

        .kuki-section-title {
            color: #172B3A;
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 17px;
        }

        .kuki-stat {
            background: white;
            border: 1px solid #EAE5DA;
            border-radius: 15px;
            padding: 21px;
            height: 100%;
            box-shadow: 0 3px 12px rgba(23,43,58,.04);
            transition: .2s;
        }

        .kuki-stat:hover,
        .kuki-menu:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(23,43,58,.09);
        }

        .kuki-stat-label {
            color: #777D80;
            font-size: 14px;
            margin-bottom: 9px;
        }

        .kuki-stat-number {
            color: #172B3A;
            font-size: 29px;
            font-weight: 750;
            line-height: 1.2;
        }

        .kuki-stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F1EBDD;
            color: #94733D;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .kuki-menu {
            display: block;
            height: 100%;
            padding: 22px;
            background: white;
            border: 1px solid #EAE5DA;
            border-radius: 15px;
            text-decoration: none;
            transition: .2s;
            box-shadow: 0 3px 12px rgba(23,43,58,.04);
        }

        .kuki-menu:hover {
            text-decoration: none;
        }

        .kuki-menu-icon {
            width: 45px;
            height: 45px;
            border-radius: 13px;
            background: #172B3A;
            color: #E9DFC9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            margin-bottom: 15px;
        }

        .kuki-menu h6 {
            color: #172B3A;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .kuki-menu p {
            color: #858585;
            font-size: 13px;
            margin: 0;
        }

        .kuki-panel {
            background: white;
            border: 1px solid #EAE5DA;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(23,43,58,.04);
        }

        .kuki-booking {
            padding: 15px 0;
            border-bottom: 1px solid #EEEAE2;
        }

        .kuki-booking:last-child {
            border-bottom: none;
        }

        .kuki-primary-btn {
            display: inline-block;
            background: #172B3A;
            color: white;
            padding: 11px 21px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 600;
        }

        .kuki-primary-btn:hover {
            background: #29495A;
            color: white;
        }

        @media(max-width: 576px) {
            .kuki-hero {
                padding: 25px 20px;
            }

            .kuki-hero h2 {
                font-size: 22px;
            }

            .kuki-container {
                padding: 0 15px;
            }
        }
    </style>

    <div class="kuki-dashboard">
        <div class="kuki-container">

            {{-- HEADER --}}
            <div class="kuki-hero">
                <div class="kuki-accent"></div>
                <h2>Dashboard Kos Kuki</h2>
                <p>
                    Selamat datang, {{ auth()->user()->name }}.
                    Semoga aktivitas hari ini berjalan lancar.
                </p>
            </div>

            {{-- DASHBOARD PEMILIK DAN PENJAGA --}}
            @if($role === 'pemilik' || $role === 'penjaga')

                <h5 class="kuki-section-title">Ringkasan Pengelolaan</h5>

                @php
                    $mainStats = [
                        ['Total Kamar', $data['totalKamar'], '⌂'],
                        ['Kamar Tersedia', $data['kamarTersedia'], '✓'],
                        ['Kamar Terisi', $data['kamarTerisi'], '▣'],
                        ['Penghuni Aktif', $data['totalPenghuni'], '♙'],
                    ];

                    $otherStats = [
                        ['Kamar Dipesan', $data['kamarDipesan']],
                        ['Pemesanan Menunggu', $data['pemesananMenunggu']],
                        ['Total Tagihan', $data['totalTagihan']],
                        ['Tagihan Belum Dibayar', $data['tagihanBelumDibayar']],
                        ['Pembayaran Menunggu', $data['pembayaranMenunggu']],
                    ];
                @endphp

                {{-- STATISTIK UTAMA --}}
                <div class="row g-3 mb-4">
                    @foreach($mainStats as $stat)
                        <div class="col-6 col-lg-3">
                            <div class="kuki-stat">
                                <div class="kuki-stat-icon">{{ $stat[2] }}</div>
                                <div class="kuki-stat-label">{{ $stat[0] }}</div>
                                <div class="kuki-stat-number">{{ $stat[1] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- STATISTIK LAINNYA --}}
                <h5 class="kuki-section-title">Informasi Lainnya</h5>

                <div class="row g-3 mb-5">
                    @foreach($otherStats as $stat)
                        <div class="col-6 col-md-4 col-lg">
                            <div class="kuki-stat">
                                <div class="kuki-stat-label">{{ $stat[0] }}</div>
                                <div class="kuki-stat-number">{{ $stat[1] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- MENU --}}
                <h5 class="kuki-section-title">Menu Pengelolaan</h5>

                <div class="row g-3">
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('kamar.index') }}" class="kuki-menu">
                            <div class="kuki-menu-icon">⌂</div>
                            <h6>Manajemen Kamar</h6>
                            <p>Kelola data dan status kamar kos.</p>
                        </a>
                    </div>

                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('penghuni.index') }}" class="kuki-menu">
                            <div class="kuki-menu-icon">♙</div>
                            <h6>Manajemen Penghuni</h6>
                            <p>Kelola data penghuni kos.</p>
                        </a>
                    </div>

                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('pemesanan.index') }}" class="kuki-menu">
                            <div class="kuki-menu-icon">▤</div>
                            <h6>Manajemen Pemesanan</h6>
                            <p>Periksa dan kelola pemesanan.</p>
                        </a>
                    </div>

                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('pembayaran.index') }}" class="kuki-menu">
                            <div class="kuki-menu-icon">↗</div>
                            <h6>Pembayaran</h6>
                            <p>Pantau pembayaran penghuni.</p>
                        </a>
                    </div>

                    @if($role === 'pemilik')
                        <div class="col-6 col-md-4 col-lg-3">
                            <a href="{{ route('pembayaran-pemesanan.index') }}" class="kuki-menu">
                                <div class="kuki-menu-icon">✓</div>
                                <h6>Verifikasi Uang Pemesanan</h6>
                                <p>Periksa dan konfirmasi pembayaran calon penghuni.</p>
                            </a>
                        </div>
                    @endif

                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('tagihan.index') }}" class="kuki-menu">
                            <div class="kuki-menu-icon">▧</div>
                            <h6>Manajemen Tagihan</h6>
                            <p>Kelola tagihan bulanan kos.</p>
                        </a>
                    </div>

                    @if($role === 'pemilik')
                        <div class="col-6 col-md-4 col-lg-3">
                            <a href="{{ route('user.index') }}" class="kuki-menu">
                                <div class="kuki-menu-icon">♧</div>
                                <h6>Manajemen Pengguna</h6>
                                <p>Kelola akun dan hak akses.</p>
                            </a>
                        </div>
                    @endif
                </div>

            {{-- DASHBOARD CALON PENGHUNI --}}
            @elseif($role === 'calon_penghuni')

                <div class="kuki-panel mb-4">
                    <h4 style="color:#172B3A;font-weight:700;">
                        Selamat Datang, Calon Penghuni!
                    </h4>
                    <p class="text-muted">
                        Temukan kamar yang sesuai dan ajukan pemesanan
                        dengan mudah melalui Kos Kuki.
                    </p>

                    <h5 style="color:#94733D;">
                        {{ $data['kamarTersedia'] }} kamar tersedia
                    </h5>

                    <a href="{{ route('pemesanan.create') }}"
                       class="kuki-primary-btn mt-3">
                        + Ajukan Pemesanan
                    </a>
                </div>

                <div class="kuki-panel">
                    <h5 class="kuki-section-title">Riwayat Pemesanan Saya</h5>

                    @forelse($data['pemesananSaya'] as $pemesanan)
                        <div class="kuki-booking">
                            <strong style="color:#172B3A;">
                                {{ $pemesanan->kamar->kode_kamar ?? '-' }}
                            </strong>
                            <p class="mb-1 text-muted">
                                Tanggal masuk: {{ $pemesanan->tanggal_masuk }}
                            </p>
                            <p class="mb-0">
                                Status: {{ ucfirst($pemesanan->status) }}
                            </p>
                        </div>
                    @empty
                        <p class="text-muted mb-0">
                            Anda belum memiliki pemesanan kamar.
                        </p>
                    @endforelse
                </div>

            {{-- DASHBOARD PENGHUNI --}}
            @elseif($role === 'penghuni')

                <div class="kuki-panel">
                    <h4 style="color:#172B3A;font-weight:700;">
                        Dashboard Penghuni
                    </h4>
                    <p class="text-muted mb-0">
                        Selamat datang di Kos Kuki.
                        Informasi kamar dan tagihan akan tersedia
                        melalui dashboard penghuni.
                    </p>
                </div>

            @endif

        </div>
    </div>
</x-app-layout>
