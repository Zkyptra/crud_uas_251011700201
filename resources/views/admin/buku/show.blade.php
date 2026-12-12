@extends('admin.template')

@section('title', 'Detail Buku')
@section('judul', 'Detail Buku')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <span class="label-kecil">Inventaris &middot; Detail buku</span>
            <h2 class="h3 fw-bold mb-0" style="color:var(--marun)">{{ $buku->judul_buku }}</h2>
            <div class="text-muted small">ID Buku {{ $buku->kode }} &middot; {{ $buku->penulis }}</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.buku.edit', $buku->id_buku) }}" class="btn btn-emas">Edit</a>
            <a href="{{ route('admin.buku.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4 col-lg-3">
            <div class="admin-kartu p-3 text-center">
                <img src="{{ $buku->gambar_url }}" alt="Sampul {{ $buku->judul_buku }}" class="preview-sampul" style="width:100%;max-width:240px">
            </div>
        </div>
        <div class="col-md-8 col-lg-9">
            <div class="admin-kartu p-4">
                <div class="row g-4">
                    <div class="col-sm-6"><span class="label-kecil">Penulis</span><div>{{ $buku->penulis }}</div></div>
                    <div class="col-sm-6"><span class="label-kecil">Penerbit</span><div>{{ $buku->penerbit }}</div></div>
                    <div class="col-sm-4"><span class="label-kecil">Tahun terbit</span><div>{{ $buku->tahun_terbit }}</div></div>
                    <div class="col-sm-4"><span class="label-kecil">Kategori</span><div>{{ $buku->kategori }}</div></div>
                    <div class="col-sm-4"><span class="label-kecil">Status</span><div><span class="badge rounded-pill text-bg-{{ $buku->status_warna }}">{{ $buku->status }}</span></div></div>
                    <div class="col-sm-4"><span class="label-kecil">Stok</span><div>{{ $buku->stok }} eksemplar</div></div>
                    <div class="col-sm-4"><span class="label-kecil">Populer minggu ini</span><div>{{ $buku->is_populer ? 'Ya' : 'Tidak' }}</div></div>
                    <div class="col-sm-4"><span class="label-kecil">Terakhir diubah</span><div>{{ $buku->updated_at?->translatedFormat('d M Y, H:i') }}</div></div>
                    <div class="col-12"><span class="label-kecil">Sinopsis</span><div>{{ $buku->sinopsis ?: '-' }}</div></div>
                </div>
            </div>
        </div>
    </div>
@endsection
