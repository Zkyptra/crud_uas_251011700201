{{-- Menu utama. Mau ubah/tambah menu? Cukup edit array ini. --}}
@php
    // Di beranda link berupa "#bagian" (scroll halus), di halaman lain kembali ke beranda lebih dulu.
    $awalan = request()->routeIs('beranda') ? '' : route('beranda');
    $menu = [
        ['label' => 'Pintu Masuk', 'id' => 'beranda'],
        ['label' => 'Rak Buku',    'id' => 'rak-buku'],
        ['label' => 'Ruang Baca',  'id' => 'ruang-baca'],
        ['label' => 'Tentang Kami', 'id' => 'tentang'],
        ['label' => 'Hubungi',     'id' => 'hubungi'],
    ];
@endphp

<nav class="navbar navbar-expand-lg fixed-top lh-nav" id="navLH">
    <div class="container">
        <a class="lh-brand" href="{{ $awalan ?: '#beranda' }}">
            <span class="lh-brand-tanda">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            </span>
            <span>
                <span class="lh-brand-nama">Library<span>Hub</span></span>
                <small class="lh-brand-tag d-none d-sm-block">{{ config('libraryhub.tagline') }}</small>
            </span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
            aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                @foreach ($menu as $item)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ $awalan }}#{{ $item['id'] }}">{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
            <div class="tombol-nav d-flex align-items-lg-center gap-2">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-emas">Buka Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-garis">Masuk</a>
                    <a href="{{ $awalan }}#rak-buku" class="btn btn-emas">Jelajahi</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
