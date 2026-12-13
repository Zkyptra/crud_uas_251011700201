<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Artisan;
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
     * KHUSUS HOSTING tanpa terminal (mis. Wasmer): jika AUTO_MIGRATE=true diatur di server
     * dan tabel "books" belum ada, jalankan "migrate --seed" otomatis pada request pertama.
     */
    private function migrasiOtomatisJikaDiminta(): void
    {
        if (! config('libraryhub.auto_migrate') || $this->app->runningInConsole()) {
            return;
        }

        try {
            if (! Schema::hasTable('books')) {
                Artisan::call('migrate', ['--force' => true, '--seed' => true]);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}