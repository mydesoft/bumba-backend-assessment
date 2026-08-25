<?php

namespace App\Modules\Badge\Providers;

use Illuminate\Support\ServiceProvider;

class BadgeServiceProvider extends ServiceProvider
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
        $this->loadMigrationsFrom(__DIR__.'/../Database');
    }
}
