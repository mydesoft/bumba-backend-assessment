<?php

namespace App\Modules\Cashback\Providers;

use Illuminate\Support\ServiceProvider;

class CashbackServiceProvider extends ServiceProvider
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
