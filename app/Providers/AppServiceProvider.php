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
        // Production traffic reaches the app through Railway's HTTPS proxy.
        // Force HTTPS and pin generated URLs to APP_URL so an untrusted Host
        // header cannot poison password-reset links or other absolute URLs.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');

            $rootUrl = config('app.url');

            if (is_string($rootUrl) && $rootUrl !== '') {
                URL::forceRootUrl($rootUrl);
            }
        }
    }
}
