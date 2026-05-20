<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema; // ini buat manggil fiturnya
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // tambahin baris ini biar gak error pas migrate
        Schema::defaultStringLength(191);
    }
}