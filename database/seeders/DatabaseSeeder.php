<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** php artisan migrate --seed  (aman dijalankan ulang: data tidak dobel) */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,   // akun admin (password di-hash)
            BukuSeeder::class,   // 12 buku contoh
        ]);
    }
}
