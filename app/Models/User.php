<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/** Akun administrator (tabel "users": name, username, password). */
class User extends Authenticatable
{
    protected $fillable = ['name', 'username', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            // Password otomatis di-hash (bcrypt) saat disimpan.
            'password' => 'hashed',
        ];
    }
}
