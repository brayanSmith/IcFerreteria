<?php

namespace App\Providers;
use App\Models\MateriaPrima;
use App\Observers\MateriaPrimaObserver;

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
        //
        MateriaPrima::observe(MateriaPrimaObserver::class);
    }
}
