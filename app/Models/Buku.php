<?php

namespace App\Models;

use App\Support\BerkasGambar;
use Illuminate\Database\Eloquent\Model;

/** Model Data Buku Perpustakaan -> tabel "books". */
class Buku extends Model
{
    protected $table = 'books';

    protected $primaryKey = 'id_buku';

    /** Pilihan status buku (dipakai form, validasi, dan filter). */
    public const STATUS = ['Tersedia', 'Dipinjam', 'Dalam Perawatan'];

    protected $fillable = [
        'gambar',
        'judul_buku',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'kategori',
        'sinopsis',
        'status',
        'stok',
        'is_populer',
    ];

    protected function casts(): array
    {
        return [
            'tahun_terbit' => 'integer',
            'stok'         => 'integer',
            'is_populer'   => 'boolean',
        ];
    }

    /** $buku->gambar_url => URL sampul (bawaan seeder atau hasil upload). */
    public function getGambarUrlAttribute(): string
    {
        return BerkasGambar::url($this->gambar);
    }

    /** Kelas warna badge status (Bootstrap). */
    public function getStatusWarnaAttribute(): string
    {
        return match ($this->status) {
            'Tersedia' => 'success',
            'Dipinjam' => 'warning',
            default    => 'danger',
        };
    }

    /** $buku->kode => "BK-0001" (tampilan ID Buku). */
    public function getKodeAttribute(): string
    {
        return 'BK-' . str_pad((string) $this->id_buku, 4, '0', STR_PAD_LEFT);
    }
}
