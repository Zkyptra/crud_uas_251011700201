@extends('layouts.publik')

@section('title', 'Perpustakaan Digital')
@section('body-atribut')data-bs-spy="scroll" data-bs-target="#navLH" data-bs-root-margin="-30% 0px -60% 0px" data-bs-smooth-scroll="true" tabindex="0"@endsection

@section('content')

    {{-- ================= PINTU MASUK (hero) ================= --}}
    <header class="lh-hero" id="beranda">
        <div class="container position-relative">
            <span class="lh-hero-lencana">Perpustakaan Digital</span>
            <h1>Untuk pikiran yang berkelana, dan <em>kata-kata yang abadi.</em></h1>
            <p class="lead">Temukan koleksi buku pilihan dari penulis dan penerbit ternama, tertata rapi dalam satu tempat.</p>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="#rak-buku" class="btn btn-emas btn-lg">Jelajahi Rak Buku</a>
                <a href="#ruang-baca" class="btn btn-garis-terang btn-lg">Lihat Ruang Baca</a>
            </div>

            <div class="lh-statistik">
                <div class="lh-stat"><strong data-hitung="{{ $statistik['judul'] }}">{{ $statistik['judul'] }}</strong><span>Judul Buku</span></div>
                <div class="lh-stat"><strong data-hitung="{{ $statistik['penulis'] }}">{{ $statistik['penulis'] }}</strong><span>Penulis</span></div>
                <div class="lh-stat"><strong data-hitung="{{ $statistik['penerbit'] }}">{{ $statistik['penerbit'] }}</strong><span>Penerbit</span></div>
                <div class="lh-stat"><strong data-hitung="{{ $statistik['eksemplar'] }}">{{ $statistik['eksemplar'] }}</strong><span>Eksemplar</span></div>
            </div>
            <a href="#rak-buku" class="lh-panah">Gulir ke bawah &darr;</a>
        </div>
    </header>

    {{-- ================= RAK BUKU ================= --}}
    <section class="lh-seksi" id="rak-buku">
        <div class="container">

            {{-- Populer minggu ini --}}
            <div class="d-flex justify-content-between align-items-end mb-4 muncul">
                <div>
                    <span class="lh-kicker">Pilihan pembaca</span>
                    <h2 class="lh-judul">Populer Minggu Ini</h2>
                </div>
            </div>

            @if ($populer->isEmpty())
                <p class="text-muted">Belum ada buku. Tambahkan lewat halaman admin.</p>
            @else
                <div class="populer-baris muncul">
                    @foreach ($populer as $buku)
                        <div>@include('publik._kartu', ['buku' => $buku])</div>
                    @endforeach
                </div>
            @endif

            {{-- Semua koleksi --}}
            <div class="mt-5 pt-4 muncul">
                <span class="lh-kicker">Seluruh koleksi</span>
                <h2 class="lh-judul mb-4">Jelajahi Rak Buku</h2>

                <div class="rak-toolbar mb-4">
                    <div class="row g-3 align-items-center">
                        <div class="col-lg-4">
                            <input type="search" id="cariBuku" class="form-control" placeholder="Cari judul, penulis, atau penerbit..." aria-label="Cari buku">
                        </div>
                        <div class="col-lg-8">
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="kategori-chip aktif" data-kategori="semua">Semua</button>
                                @foreach ($kategoriList as $kategori)
                                    <button type="button" class="kategori-chip" data-kategori="{{ strtolower($kategori) }}">{{ $kategori }}</button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <p class="small text-muted mb-3" id="jumlahBuku" aria-live="polite"></p>

                <div class="row g-4" id="rakBuku">
                    @foreach ($semuaBuku as $buku)
                        <div class="col-6 col-md-4 col-lg-3" data-buku
                            data-kategori="{{ strtolower($buku->kategori) }}"
                            data-cari="{{ strtolower($buku->judul_buku . ' ' . $buku->penulis . ' ' . $buku->penerbit) }}">
                            @include('publik._kartu', ['buku' => $buku])
                        </div>
                    @endforeach
                </div>

                <div class="rak-kosong" id="rakKosong">Tidak ada buku yang cocok dengan pencarian Anda.</div>

                <div class="text-center mt-4">
                    <button type="button" id="lebihBanyak" class="btn btn-garis d-none">Tampilkan lebih banyak</button>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= RUANG BACA ================= --}}
    <section class="lh-seksi lh-ruang" id="ruang-baca">
        <div class="container position-relative">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 muncul">
                    <div class="ruang-foto">
                        <img src="{{ asset('images/perpustakaan.jpg') }}" alt="Ruang baca perpustakaan dengan rak buku tinggi" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6 muncul">
                    <span class="lh-kicker">Ruang Baca</span>
                    <h2 class="lh-judul mb-4">Tempat tenang untuk membaca dan berfikir</h2>
                    <p class="text-white-50 mb-4">Rak-rak tinggi, cahaya hangat, dan koleksi yang tertata menjadikan perpustakaan ini tempat yang nyaman untuk tinggal lebih lama.</p>
                    <div class="row g-3">
                        @foreach (config('libraryhub.fasilitas') as $fasilitas)
                            <div class="col-sm-6">
                                <div class="fasilitas-kartu">
                                    <div class="ikon">{{ $loop->iteration }}</div>
                                    <h3>{{ $fasilitas['judul'] }}</h3>
                                    <p>{{ $fasilitas['isi'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= TENTANG KAMI ================= --}}
    <section class="lh-seksi lh-tentang" id="tentang">
        <div class="container">
            <div class="text-center mb-5 muncul">
                <span class="lh-kicker">Tentang Kami</span>
                <h2 class="lh-judul tengah">Mengenal LibraryHub</h2>
            </div>
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-6 muncul">
                    @foreach (config('libraryhub.tentang') as $paragraf)
                        <p class="{{ $loop->last ? 'mb-0' : '' }}">{{ $paragraf }}</p>
                    @endforeach
                </div>
                <div class="col-lg-3 col-md-6 muncul">
                    <div class="visi-kartu">
                        <h3>Visi</h3>
                        <p class="mb-0 small">{{ config('libraryhub.visi') }}</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 muncul">
                    <div class="visi-kartu">
                        <h3>Misi</h3>
                        <ul class="misi-daftar">
                            @foreach (config('libraryhub.misi') as $misi)
                                <li>{{ $misi }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= HUBUNGI ================= --}}
    <section class="lh-seksi lh-hubungi" id="hubungi">
        <div class="container">
            <div class="text-center mb-5 muncul">
                <span class="lh-kicker">Hubungi</span>
                <h2 class="lh-judul tengah">Kunjungi atau Hubungi Kami</h2>
            </div>
            <div class="row g-4 mb-5">
                <div class="col-sm-6 col-lg-3 muncul">
                    <div class="kontak-kartu">
                        <div class="ikon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
                        <h3>Alamat</h3>
                        <p>{{ config('libraryhub.alamat') }}</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 muncul">
                    <div class="kontak-kartu">
                        <div class="ikon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></div>
                        <h3>Telepon</h3>
                        <p>{{ config('libraryhub.telepon') }}</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 muncul">
                    <div class="kontak-kartu">
                        <div class="ikon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
                        <h3>Email</h3>
                        <p>{{ config('libraryhub.email') }}</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 muncul">
                    <div class="kontak-kartu">
                        <div class="ikon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                        <h3>Jam Buka</h3>
                        <p>{{ config('libraryhub.jam_buka') }}</p>
                    </div>
                </div>
            </div>

            <div class="cta-pita muncul">
                <h3 class="mb-2">Ada pertanyaan tentang koleksi kami?</h3>
                <p class="mb-3 text-white-50">Kirim pesan lewat WhatsApp, kami bantu carikan bukunya.</p>
                <a class="btn btn-emas btn-lg" target="_blank" rel="noopener"
                    href="https://wa.me/{{ config('libraryhub.whatsapp') }}?text={{ rawurlencode('Halo LibraryHub, saya ingin bertanya tentang koleksi buku.') }}">Chat via WhatsApp</a>
            </div>
        </div>
    </section>
@endsection
