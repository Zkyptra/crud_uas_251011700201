<?php

/*
|--------------------------------------------------------------------------
| Data LibraryHub
|--------------------------------------------------------------------------
| Semua teks identitas ada di SINI. Ubah isi file ini (nama, alamat, kontak)
| dan seluruh halaman website ikut berubah.
| Dipanggil di Blade dengan: config('libraryhub.nama')
*/

return [

    'nama'    => 'LibraryHub',
    'auto_migrate' => env('AUTO_MIGRATE', false),
    'tagline' => 'Tempat buku hidup, gagasan tumbuh',
    'singkat' => 'Perpustakaan digital yang menata koleksi buku agar mudah dicari, dibaca, dan dikelola.',

    // --- Kontak (data contoh, silakan ganti) ---
    'alamat'   => 'Jl. Dinamis 2 no.32, Limo, Depok, Jawa Barat 16515',
    'telepon'  => '085776618053',
    'whatsapp' => '6285776618053',   // format internasional, tanpa + dan spasi
    'email'    => 'virizkyputrazharidh@gmail.com',
    'jam_buka' => 'Senin - Sabtu, 08.00 - 20.00 WIB',

    // --- Tentang Kami ---
    'tentang' => [
        'LibraryHub adalah perpustakaan digital yang dirancang untuk memudahkan pembaca menemukan buku. Koleksi ditata rapi berdasarkan judul, penulis, penerbit, tahun terbit, dan kategori, sehingga pencarian terasa seperti menyusuri rak buku yang tertata.',
        'Di balik layar, pustakawan mengelola seluruh data lewat halaman administrator: menambah koleksi baru, memperbarui informasi, mengganti sampul, hingga mencetak laporan koleksi dalam bentuk PDF.',
    ],
    'visi' => 'Menjadi pintu masuk yang ramah bagi siapa saja yang ingin membaca, belajar, dan bertumbuh lewat buku.',
    'misi' => [
        'Menyediakan katalog buku yang lengkap, rapi, dan mudah dicari.',
        'Menjaga data koleksi tetap akurat lewat pengelolaan terpusat.',
        'Menumbuhkan budaya membaca di lingkungan kampus dan masyarakat.',
    ],

    // Fasilitas yang ditampilkan pada bagian "Ruang Baca"
    'fasilitas' => [
        ['judul' => 'Koleksi Tertata',   'isi' => 'Buku dikelompokkan per kategori dengan ID unik agar mudah dilacak.'],
        ['judul' => 'Katalog Digital',   'isi' => 'Cari judul, penulis, atau penerbit langsung dari layar ponsel maupun komputer.'],
        ['judul' => 'Ruang Nyaman',      'isi' => 'Rak tinggi, pencahayaan hangat, dan sudut baca yang tenang.'],
        ['judul' => 'Laporan Koleksi',   'isi' => 'Pustakawan dapat mencetak daftar koleksi terbaru dalam format PDF.'],
    ],
];
