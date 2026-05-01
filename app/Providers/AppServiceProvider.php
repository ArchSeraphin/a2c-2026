<?php

namespace App\Providers;

use App\Services\LiveProduction\LiveProductionSource;
use App\Services\LiveProduction\ProfileBasedSource;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(LiveProductionSource::class, function () {
            return new ProfileBasedSource(base_path('docs/live-production-data.json'));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
