{{-- Kartu satu buku. Variabel: $buku, $lencana (opsional) --}}
<a href="{{ route('buku.detail', $buku->id_buku) }}" class="buku-kartu">
    <div class="buku-sampul">
        <img src="{{ $buku->gambar_url }}" alt="Sampul buku {{ $buku->judul_buku }}" loading="lazy">
        @if ($buku->status !== 'Tersedia')
            <span class="buku-lencana buku-status">{{ $buku->status }}</span>
        @endif
        @if (! empty($lencana))
            <span class="buku-lencana">{{ $lencana }}</span>
        @endif
    </div>
    <div class="buku-info">
        <p class="buku-penulis">oleh {{ $buku->penulis }}</p>
        <h3 class="buku-judul">{{ $buku->judul_buku }}</h3>
        <div class="buku-meta">
            <span class="pil">{{ $buku->kategori }}</span>
            <span>{{ $buku->tahun_terbit }}</span>
        </div>
    </div>
</a>
