<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | Admin {{ config('libraryhub.nama') }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('DataTables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="{{ asset('DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('DataTables/datatables.min.js') }}"></script>
</head>

@php
    $menuAdmin = [
        ['label' => 'Dashboard',  'route' => 'admin.dashboard',  'aktif' => 'admin.dashboard',
         'ikon' => '<rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/>'],
        ['label' => 'Data Buku',  'route' => 'admin.buku.index', 'aktif' => 'admin.buku.*',
         'ikon' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>'],
    ];
@endphp

<body class="admin-body">
    <aside class="admin-sidebar" id="sidebarAdmin">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}">
            <span class="tanda">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </span>
            <span><span class="nama">Library<span>Hub</span></span><small>Panel Admin</small></span>
        </a>

        <div class="admin-menu-judul">Menu</div>
        <ul class="nav flex-column">
            @foreach ($menuAdmin as $item)
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs($item['aktif']) ? 'active' : '' }}" href="{{ route($item['route']) }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $item['ikon'] !!}</svg>
                        {{ $item['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="admin-menu-judul">Laporan</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.laporan.cetak') }}" target="_blank">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                    Cetak Laporan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.laporan.unduh') }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Unduh PDF
                </a>
            </li>
        </ul>

        <div class="admin-menu-judul">Lainnya</div>
        <ul class="nav flex-column flex-grow-1">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('beranda') }}" target="_blank">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    Lihat Website
                </a>
            </li>
        </ul>

        <div class="keluar">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger w-100">Logout</button>
            </form>
        </div>
    </aside>

    <div class="admin-konten">
        <div class="admin-topbar">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="tombol-sidebar" id="tombolSidebar" aria-label="Buka menu">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <h1>@yield('judul', 'Dashboard')</h1>
            </div>
            <div class="user-pil">
                <span class="avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
            </div>
        </div>

        <main class="admin-isi">
            {{-- Notifikasi berhasil / gagal --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Data belum bisa disimpan.</strong> Periksa kolom yang ditandai merah.
                </div>
            @endif

            @yield('content')
        </main>

        <div class="admin-kaki">
            <span>&copy; {{ date('Y') }} {{ config('libraryhub.nama') }}</span>
            <span>UAS Rekayasa Web &middot; Universitas Pamulang</span>
        </div>
    </div>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // DataTables (bahasa Indonesia) untuk semua tabel dengan class "datatable":
        // fitur pencarian, pagination, dan pengaturan jumlah data per halaman.
        $(document).ready(function () {
            $('.datatable').DataTable({
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50, 100],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    infoFiltered: '(disaring dari _MAX_ data)',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Belum ada data',
                    paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
                },
                columnDefs: [{ orderable: false, targets: 'no-sort' }]
            });
        });

        // Menu samping di HP
        document.getElementById('tombolSidebar').addEventListener('click', function () {
            document.getElementById('sidebarAdmin').classList.toggle('terbuka');
        });
        document.addEventListener('click', function (e) {
            var bar = document.getElementById('sidebarAdmin');
            if (bar.classList.contains('terbuka') && !bar.contains(e.target) && !e.target.closest('#tombolSidebar')) {
                bar.classList.remove('terbuka');
            }
        });

        // Pratinjau gambar sebelum diupload: <input type="file" data-preview="id-gambar">
        document.querySelectorAll('input[type=file][data-preview]').forEach(function (input) {
            input.addEventListener('change', function () {
                var gambar = document.getElementById(input.dataset.preview);
                var file = input.files[0];
                if (file && gambar) {
                    gambar.src = URL.createObjectURL(file);
                    gambar.classList.remove('d-none');
                }
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
