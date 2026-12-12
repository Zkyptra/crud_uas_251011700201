<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /** Data contoh (silakan diubah dari halaman admin). Aman dijalankan ulang. */
    public function run(): void
    {
        $data = [
            ['laskar-pelangi', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 'Novel', 5, true,
                'Kisah sepuluh anak dari Belitung yang bersekolah di bangunan reyot, dibimbing guru yang percaya bahwa mimpi layak diperjuangkan.'],
            ['bumi-manusia', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Lentera Dipantara', 2005, 'Sastra', 3, true,
                'Minke, pribumi terpelajar di masa kolonial, bertemu Nyai Ontosoroh dan Annelies, lalu belajar arti keadilan dan harga diri.'],
            ['negeri-5-menara', 'Negeri 5 Menara', 'A. Fuadi', 'Gramedia Pustaka Utama', 2009, 'Novel', 4, true,
                'Enam santri di pondok pesantren di Jawa Timur memegang satu mantra: man jadda wajada, siapa bersungguh-sungguh akan berhasil.'],
            ['filosofi-teras', 'Filosofi Teras', 'Henry Manampiring', 'Penerbit Buku Kompas', 2018, 'Pengembangan Diri', 6, true,
                'Pengantar Stoisisme yang ringan untuk menghadapi emosi negatif dan hal-hal di luar kendali dalam kehidupan sehari-hari.'],
            ['atomic-habits', 'Atomic Habits', 'James Clear', 'Gramedia Pustaka Utama', 2019, 'Pengembangan Diri', 8, true,
                'Cara praktis membangun kebiasaan baik dan meninggalkan kebiasaan buruk lewat perubahan-perubahan kecil yang konsisten.'],
            ['sapiens', 'Sapiens', 'Yuval Noah Harari', 'Kepustakaan Populer Gramedia', 2017, 'Sejarah', 4, false,
                'Ringkasan sejarah umat manusia, dari kemunculan Homo sapiens hingga revolusi kognitif, pertanian, dan sains.'],
            ['laut-bercerita', 'Laut Bercerita', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia', 2017, 'Sastra', 3, false,
                'Novel tentang aktivis mahasiswa yang hilang di akhir masa Orde Baru, diceritakan dari sisi korban dan keluarga yang menunggu.'],
            ['cantik-itu-luka', 'Cantik Itu Luka', 'Eka Kurniawan', 'Gramedia Pustaka Utama', 2004, 'Sastra', 2, false,
                'Saga keluarga Dewi Ayu di kota fiktif Halimunda yang merentang dari masa kolonial hingga pasca kemerdekaan.'],
            ['pulang', 'Pulang', 'Tere Liye', 'Republika', 2015, 'Novel', 5, false,
                'Petualangan Bujang, anak dari pedalaman Sumatra yang terjun ke dunia gelap shadow economy dan mencari arti pulang.'],
            ['dilan-1990', 'Dilan 1990', 'Pidi Baiq', 'Pastel Books', 2014, 'Novel', 6, false,
                'Kisah cinta remaja Milea dan Dilan di Bandung tahun 1990, penuh humor dan rayuan yang tidak biasa.'],
            ['ronggeng-dukuh-paruk', 'Ronggeng Dukuh Paruk', 'Ahmad Tohari', 'Gramedia Pustaka Utama', 2003, 'Sastra', 2, false,
                'Srintil, gadis dukuh miskin yang dinobatkan menjadi ronggeng, terseret arus perubahan zaman yang tak ia pahami.'],
            ['hujan', 'Hujan', 'Tere Liye', 'Gramedia Pustaka Utama', 2016, 'Novel', 5, false,
                'Cerita tentang persahabatan, kehilangan, dan harapan di masa depan ketika bencana besar mengubah dunia.'],
        ];

        // Contoh status selain "Tersedia"
        $statusKhusus = ['Sapiens' => 'Dipinjam', 'Cantik Itu Luka' => 'Dalam Perawatan'];

        foreach ($data as [$slug, $judul, $penulis, $penerbit, $tahun, $kategori, $stok, $populer, $sinopsis]) {
            Buku::updateOrCreate(
                ['judul_buku' => $judul],
                [
                    'gambar'       => "images/buku/{$slug}.jpg",
                    'status'       => $statusKhusus[$judul] ?? 'Tersedia',
                    'penulis'      => $penulis,
                    'penerbit'     => $penerbit,
                    'tahun_terbit' => $tahun,
                    'kategori'     => $kategori,
                    'stok'         => $stok,
                    'is_populer'   => $populer,
                    'sinopsis'     => $sinopsis,
                ]
            );
        }
    }
}
