@extends('admin.template')

@section('title', 'Data Buku')
@section('judul', 'Data Buku Perpustakaan')

@section('content')
    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="ringkas-kartu"><span>Total judul tercatat</span><strong>{{ $hitung['total'] }}</strong></div></div>
        <div class="col-6 col-lg-3"><div class="ringkas-kartu"><span>Tersedia</span><strong class="text-success">{{ $hitung['tersedia'] }}</strong></div></div>
        <div class="col-6 col-lg-3"><div class="ringkas-kartu"><span>Sedang dipinjam</span><strong style="color:#B98528">{{ $hitung['dipinjam'] }}</strong></div></div>
        <div class="col-6 col-lg-3"><div class="ringkas-kartu"><span>Dalam perawatan</span><strong class="text-danger">{{ $hitung['perawatan'] }}</strong></div></div>
    </div>

    <div class="admin-kartu">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h5 mb-0">Daftar Buku</h2>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.laporan.cetak') }}" target="_blank" class="btn btn-outline-secondary btn-sm">Cetak PDF</a>
                    <a href="{{ route('admin.laporan.unduh') }}" class="btn btn-success btn-sm">Ekspor PDF</a>
                    <a href="{{ route('admin.buku.create') }}" class="btn btn-emas btn-sm">+ Tambah Buku</a>
                </div>
            </div>

            {{-- Filter kategori (memfilter tabel DataTables tanpa reload) --}}
            <div class="d-flex flex-wrap gap-2 mb-3" id="filterKategori">
                <button type="button" class="chip-admin aktif" data-kategori="">Semua data</button>
                @foreach ($kategoriList as $kategori)
                    <button type="button" class="chip-admin" data-kategori="{{ $kategori }}">{{ $kategori }}</button>
                @endforeach
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle w-100 datatable" id="tabelBuku">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th class="no-sort">Gambar</th>
                            <th>ID / Judul Buku</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Stok</th>
                            <th class="no-sort">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bukus as $buku)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><img src="{{ $buku->gambar_url }}" class="thumb-sampul" alt="Sampul {{ $buku->judul_buku }}"></td>
                                <td data-order="{{ $buku->judul_buku }}">
                                    <div class="small text-muted">{{ $buku->kode }}</div>
                                    <span class="fw-semibold">{{ $buku->judul_buku }}</span>
                                    @if ($buku->is_populer) <span class="badge" style="background:var(--emas);color:var(--arang)">Populer</span> @endif
                                </td>
                                <td>{{ $buku->penulis }}</td>
                                <td>{{ $buku->penerbit }}</td>
                                <td>{{ $buku->tahun_terbit }}</td>
                                <td>{{ $buku->kategori }}</td>
                                <td><span class="badge rounded-pill text-bg-{{ $buku->status_warna }}">{{ $buku->status }}</span></td>
                                <td>{{ $buku->stok }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('admin.buku.show', $buku->id_buku) }}" class="btn-ikon" title="Detail" aria-label="Detail">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        </a>
                                        <a href="{{ route('admin.buku.edit', $buku->id_buku) }}" class="btn-ikon ikon-edit" title="Edit" aria-label="Edit">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                                        </a>
                                        <form action="{{ route('admin.buku.destroy', $buku->id_buku) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku &quot;{{ addslashes($buku->judul_buku) }}&quot;?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-ikon ikon-hapus" title="Hapus" aria-label="Hapus">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Filter kategori: mencari tepat pada kolom "Kategori" (kolom ke-7, indeks 6)
        $(function () {
            var tabel = $('#tabelBuku').DataTable();
            $('#filterKategori').on('click', '.chip-admin', function () {
                $('#filterKategori .chip-admin').removeClass('aktif');
                $(this).addClass('aktif');
                var kategori = $(this).data('kategori');
                var pola = kategori ? '^' + $.fn.dataTable.util.escapeRegex(kategori) + '$' : '';
                tabel.column(6).search(pola, true, false).draw();
            });
        });

        // Tooltip pada tombol aksi
        document.querySelectorAll('.btn-ikon').forEach(function (el) { new bootstrap.Tooltip(el); });
    </script>
@endpush
