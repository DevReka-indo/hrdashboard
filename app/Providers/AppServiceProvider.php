<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\DemographicsService;
use App\Services\TalentaService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Daftarkan DemographicsService
        $this->app->singleton(DemographicsService::class, function ($app) {
            return new DemographicsService();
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
