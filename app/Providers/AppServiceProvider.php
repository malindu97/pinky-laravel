<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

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
        // Fix for MySQL/MariaDB key length issue with utf8mb4
        Schema::defaultStringLength(191);

        // Use Bootstrap for pagination views
        \Illuminate\Pagination\Paginator::useBootstrap();
    }
}