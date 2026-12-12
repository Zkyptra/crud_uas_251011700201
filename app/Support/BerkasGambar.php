<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Pembantu untuk file gambar sampul.
 *
 * - Gambar BAWAAN (hasil seeder) ada di  public/images/...  (path diawali "images/")
 * - Gambar UPLOAD admin disimpan lewat Laravel Storage (disk "public") di
 *   storage/app/public/buku/...  dan diakses lewat  public/storage  (php artisan storage:link)
 */
class BerkasGambar
{
    public const CADANGAN = 'images/buku-kosong.jpg';

    /** Simpan file upload lewat Laravel Storage, kembalikan path-nya (mis. "buku/abc.jpg"). */
    public static function simpan(UploadedFile $file, string $folder = 'buku'): string
    {
        return $file->store($folder, 'public');
    }

    /** Hapus file lama dari Storage. Gambar bawaan seeder tidak ikut dihapus. */
    public static function hapus(?string $path): void
    {
        if ($path && ! self::bawaan($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public static function bawaan(?string $path): bool
    {
        return $path !== null && str_starts_with($path, 'images/');
    }

    /** URL gambar untuk halaman web. */
    public static function url(?string $path): string
    {
        if (! $path) {
            return asset(self::CADANGAN);
        }

        return self::bawaan($path) ? asset($path) : asset('storage/' . $path);
    }

    /** Lokasi file di disk (untuk laporan PDF), atau null jika file tidak ada. */
    public static function lokasiFisik(?string $path): ?string
    {
        $lokasi = ! $path
            ? public_path(self::CADANGAN)
            : (self::bawaan($path) ? public_path($path) : storage_path('app/public/' . $path));

        return is_file($lokasi) ? $lokasi : null;
    }
}
