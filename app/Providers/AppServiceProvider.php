<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        // Ensure HTTPS URLs behind Render / reverse-proxy SSL termination in production
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
