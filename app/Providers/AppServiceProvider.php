<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Mendaftarkan service khusus milik aplikasi.
     */
    public function register(): void
    {
        //
    }

    /**
     * Menyiapkan service aplikasi setelah semua dependency tersedia.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
    }
}
