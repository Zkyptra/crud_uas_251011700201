<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Pembantu untuk file gambar sampul.
 *
 * - Gambar BAWAAN (seeder) ada di  public/images/...   (path "images/...")
 * - Gambar UPLOAD admin disimpan langsung di  public/uploads/buku/...  (path "uploads/buku/...")
 * - Data lama yang pernah disimpan lewat Storage (path "buku/...") tetap didukung.
 */
class BerkasGambar
{
    public const CADANGAN = 'images/buku-kosong.jpg';

    /** Simpan file upload ke public/uploads/{folder}, kembalikan path-nya. */
    public static function simpan(UploadedFile $file, string $folder = 'buku'): string
    {
        $nama = Str::random(20) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/' . $folder), $nama);

        return 'uploads/' . $folder . '/' . $nama;
    }

    /** Hapus file lama. Gambar bawaan seeder tidak ikut dihapus. */
    public static function hapus(?string $path): void
    {
        if (! $path || str_starts_with($path, 'images/')) {
            return;
        }

        if (self::dalamPublic($path)) {
            @unlink(public_path($path));
        } else {
            Storage::disk('public')->delete($path);
        }
    }

    /** Gambar bawaan seeder (public/images). */
    public static function bawaan(?string $path): bool
    {
        return $path !== null && str_starts_with($path, 'images/');
    }

    /** File yang berada langsung di folder public (bawaan atau upload baru). */
    public static function dalamPublic(?string $path): bool
    {
        return $path !== null
            && (str_starts_with($path, 'images/') || str_starts_with($path, 'uploads/'));
    }

    /** URL gambar untuk halaman web. */
    public static function url(?string $path): string
    {
        if (! $path) {
            return asset(self::CADANGAN);
        }

        return self::dalamPublic($path) ? asset($path) : asset('storage/' . $path);
    }

    /** Lokasi file di disk (untuk laporan PDF), atau null jika file tidak ada. */
    public static function lokasiFisik(?string $path): ?string
    {
        $lokasi = ! $path
            ? public_path(self::CADANGAN)
            : (self::dalamPublic($path) ? public_path($path) : storage_path('app/public/' . $path));

        return is_file($lokasi) ? $lokasi : null;
    }
}