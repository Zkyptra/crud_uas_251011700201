<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        $this->migrasiOtomatisJikaDiminta();
    }

    /**
     * KHUSUS HOSTING tanpa terminal (mis. Wasmer): jika AUTO_MIGRATE=true diatur di server,
     * - tabel yang belum ada dibuat otomatis (migrate), dan
     * - jika tabel users masih kosong, data awal (admin + buku contoh) diisi (seed).
     * Di komputer lokal AUTO_MIGRATE tidak diatur, jadi bagian ini tidak berjalan.
     */
    private function migrasiOtomatisJikaDiminta(): void
    {
        if (! config('libraryhub.auto_migrate') || $this->app->runningInConsole()) {
            return;
        }

        try {
            if (! Schema::hasTable('books') || ! Schema::hasTable('sessions') || ! Schema::hasTable('users')) {
                Artisan::call('migrate', ['--force' => true]);
            }

            if (DB::table('users')->count() === 0) {
                Artisan::call('db:seed', ['--force' => true]);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}