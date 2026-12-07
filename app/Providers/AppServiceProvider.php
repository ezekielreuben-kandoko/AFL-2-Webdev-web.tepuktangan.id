<?php

namespace App\Providers;

use App\Models\Client;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // {client} di URL boleh berupa ID atau nama klien.
        Route::bind('client', fn (string $value): Client => Client::query()
            ->where('id', $value)
            ->orWhere('client_name', $value)
            ->firstOrFail());
    }
}
