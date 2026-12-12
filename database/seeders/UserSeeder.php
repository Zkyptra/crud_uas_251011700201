<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Password otomatis di-hash oleh cast "hashed" pada model User.
        User::updateOrCreate(
            ['username' => 'admin'],
            ['name' => 'Virizky Putra Zharidho', 'password' => 'admin123']
        );
    }
}
