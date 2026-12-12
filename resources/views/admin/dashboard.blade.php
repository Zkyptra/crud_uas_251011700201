@extends('admin.template')

@section('title', 'Dashboard')
@section('judul', 'Dashboard')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="stat-kartu bg-marun">
                <div class="label">Judul Buku</div>
                <div class="angka">{{ $jumlahJudul }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-kartu bg-emas">
                <div class="label">Total Eksemplar</div>
                <div class="angka">{{ $jumlahEksemplar }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-kartu bg-arang">
                <div class="label">Kategori</div>
                <div class="angka">{{ $jumlahKategori }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-kartu bg-hijau-tua">
                <div class="label">Buku Populer</div>
                <div class="angka">{{ $jumlahPopuler }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-kartu h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 mb-0">Buku Terbaru</h2>
                        <a href="{{ route('admin.buku.index') }}" class="btn btn-marun btn-sm">Lihat Semua</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr><th>Sampul</th><th>Judul</th><th>Penulis</th><th class="text-end">Tahun</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($terbaru as $buku)
                                    <tr>
                                        <td><img src="{{ $buku->gambar_url }}" alt="" class="thumb-sampul"></td>
                                        <td><a href="{{ route('admin.buku.show', $buku->id_buku) }}" class="text-decoration-none fw-semibold">{{ $buku->judul_buku }}</a><div class="small text-muted">{{ $buku->kode }}</div></td>
                                        <td>{{ $buku->penulis }}</td>
                                        <td class="text-end">{{ $buku->tahun_terbit }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data buku.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="admin-kartu h-100">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Aksi Cepat</h2>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.buku.create') }}" class="btn btn-emas">+ Tambah Buku Baru</a>
                        <a href="{{ route('admin.buku.index') }}" class="btn btn-outline-secondary">Kelola Data Buku</a>
                        <a href="{{ route('admin.laporan.cetak') }}" target="_blank" class="btn btn-outline-secondary">Cetak Laporan PDF</a>
                        <a href="{{ route('admin.laporan.unduh') }}" class="btn btn-outline-secondary">Unduh Laporan PDF</a>
                        <a href="{{ route('beranda') }}" target="_blank" class="btn btn-outline-secondary">Lihat Website Publik</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
