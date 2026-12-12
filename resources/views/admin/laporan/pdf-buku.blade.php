<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Buku Perpustakaan</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #222; }
        .kop { text-align: center; border-bottom: 3px double #5B1A2B; padding-bottom: 8px; margin-bottom: 12px; }
        .kop h1 { font-size: 20px; margin: 0; color: #5B1A2B; letter-spacing: 1px; }
        .kop p { margin: 3px 0 0; font-size: 9px; color: #555; }
        h2 { text-align: center; font-size: 13px; margin: 0 0 3px; }
        .tanggal { text-align: center; margin-bottom: 10px; color: #555; font-size: 9px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #555; padding: 4px 5px; text-align: left; vertical-align: middle; }
        table.data th { background-color: #F3EADB; color: #5B1A2B; }
        .tengah { text-align: center !important; }
        .ringkas { margin-top: 10px; }
        .ttd { margin-top: 24px; width: 100%; }
        .ttd td { width: 50%; vertical-align: top; }
        .ttd .kanan { text-align: center; }
        img.sampul { width: 28px; height: 40px; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>LIBRARYHUB</h1>
        <p>{{ config('libraryhub.alamat') }} | Telp. {{ config('libraryhub.telepon') }} | {{ config('libraryhub.email') }}</p>
    </div>

    <h2>LAPORAN DATA BUKU PERPUSTAKAAN</h2>
    <div class="tanggal">Tanggal pembuatan laporan: {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>

    <table class="data">
        <thead>
            <tr>
                <th class="tengah" width="4%">No</th>
                <th class="tengah" width="8%">ID Buku</th>
                <th class="tengah" width="6%">Gambar</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th class="tengah" width="8%">Tahun Terbit</th>
                <th>Kategori</th>
                <th class="tengah" width="9%">Status</th>
                <th class="tengah" width="5%">Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bukus as $buku)
                @php $lokasi = \App\Support\BerkasGambar::lokasiFisik($buku->gambar); @endphp
                <tr>
                    <td class="tengah">{{ $loop->iteration }}</td>
                    <td class="tengah">{{ $buku->kode }}</td>
                    <td class="tengah">
                        @if ($lokasi && in_array(strtolower(pathinfo($lokasi, PATHINFO_EXTENSION)), ['jpg', 'jpeg']))
                            <img class="sampul" src="{{ $lokasi }}" alt="">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $buku->judul_buku }}</td>
                    <td>{{ $buku->penulis }}</td>
                    <td>{{ $buku->penerbit }}</td>
                    <td class="tengah">{{ $buku->tahun_terbit }}</td>
                    <td>{{ $buku->kategori }}</td>
                    <td class="tengah">{{ $buku->status }}</td>
                    <td class="tengah">{{ $buku->stok }}</td>
                </tr>
            @empty
                <tr><td colspan="10" class="tengah">Belum ada data buku.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="ringkas">Total judul buku: <strong>{{ $bukus->count() }}</strong> &nbsp;|&nbsp; Total eksemplar: <strong>{{ $totalStok }}</strong></p>

    <table class="ttd">
        <tr>
            <td></td>
            <td class="kanan">
                Tangerang Selatan, {{ now()->translatedFormat('d F Y') }}<br>
                Administrator,<br><br><br><br>
                <strong>{{ auth()->user()->name }}</strong>
            </td>
        </tr>
    </table>
</body>
</html>
