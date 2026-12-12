@extends('layouts.publik')

@section('title', $buku->judul_buku)
@section('deskripsi', \Illuminate\Support\Str::limit($buku->sinopsis ?: ($buku->judul_buku . ' oleh ' . $buku->penulis), 150))

@section('content')
    <section class="detail-atas">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-3 small">
                    <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('beranda') }}#rak-buku">Rak Buku</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $buku->judul_buku }}</li>
                </ol>
            </nav>
            <span class="lh-kicker">{{ $buku->kategori }}</span>
            <h1 class="display-6 fw-bold mb-0">{{ $buku->judul_buku }}</h1>
            <p class="mb-0 text-white-50">oleh {{ $buku->penulis }}</p>
        </div>
    </section>

    <div class="container pb-5">
        <div class="detail-kartu">
            <div class="row g-4">
                <div class="col-md-4">
                    <img class="detail-sampul" src="{{ $buku->gambar_url }}" alt="Sampul buku {{ $buku->judul_buku }}">
                </div>
                <div class="col-md-8">
                    <h2 class="h4 text-marun mb-3" style="color:var(--marun)">Informasi Buku</h2>
                    <table class="table detail-tabel mb-4">
                        <tbody>
                            <tr><th>ID Buku</th><td>{{ $buku->kode }}</td></tr>
                            <tr><th>Judul Buku</th><td>{{ $buku->judul_buku }}</td></tr>
                            <tr><th>Penulis</th><td>{{ $buku->penulis }}</td></tr>
                            <tr><th>Penerbit</th><td>{{ $buku->penerbit }}</td></tr>
                            <tr><th>Tahun Terbit</th><td>{{ $buku->tahun_terbit }}</td></tr>
                            <tr><th>Kategori</th><td>{{ $buku->kategori }}</td></tr>
                            <tr>
                                <th>Ketersediaan</th>
                                <td>
                                    @if ($buku->status === 'Tersedia' && $buku->stok > 0)
                                        <span class="status-stok ada">Tersedia ({{ $buku->stok }} eksemplar)</span>
                                    @else
                                        <span class="status-stok habis">{{ $buku->status === 'Tersedia' ? 'Stok habis' : $buku->status }}</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    @if ($buku->sinopsis)
                        <h2 class="h5 mb-2" style="color:var(--marun)">Sinopsis</h2>
                        <p>{{ $buku->sinopsis }}</p>
                    @endif

                    <a href="{{ route('beranda') }}#rak-buku" class="btn btn-marun mt-2">&larr; Kembali ke Rak Buku</a>
                </div>
            </div>
        </div>

        @if ($terkait->isNotEmpty())
            <div class="mt-5">
                <h2 class="lh-judul mb-4">Buku {{ $buku->kategori }} Lainnya</h2>
                <div class="row g-4">
                    @foreach ($terkait as $item)
                        <div class="col-6 col-md-3">@include('publik._kartu', ['buku' => $item])</div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
