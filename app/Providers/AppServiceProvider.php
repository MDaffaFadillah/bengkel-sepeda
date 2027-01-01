<?php

namespace App\Providers;

use App\Contracts\PembuatNomor;
use App\Services\NomorOrderServisHarian;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PembuatNomor::class, NomorOrderServisHarian::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
