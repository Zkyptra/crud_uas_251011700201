<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel "books" = Data Buku Perpustakaan (NIM berakhiran 1).
     *
     * Kolom wajib dari soal : ID Buku, Gambar, Judul Buku, Penulis, Penerbit, Tahun Terbit
     * Kolom pendukung       : kategori, sinopsis, status, stok, is_populer (boleh ditambahkan, ketentuan c)
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id('id_buku');                          // ID Buku
            $table->string('gambar');                       // Gambar (path sampul)
            $table->string('judul_buku');                   // Judul Buku
            $table->string('penulis');                      // Penulis
            $table->string('penerbit');                     // Penerbit
            $table->unsignedSmallInteger('tahun_terbit');   // Tahun Terbit

            // --- kolom pendukung (opsional) ---
            $table->string('kategori')->default('Umum');
            $table->text('sinopsis')->nullable();
            $table->string('status', 30)->default('Tersedia'); // Tersedia / Dipinjam / Dalam Perawatan
            $table->unsignedInteger('stok')->default(1);
            $table->boolean('is_populer')->default(false);  // tampil di "Populer Minggu Ini"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
