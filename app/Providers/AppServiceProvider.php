<?php

namespace App\Providers;

use App\Models\Client;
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
        // Route Model Binding eksplisit untuk Client
        // Memastikan {client} selalu di-resolve lewat Client::findOrFail()
        \Illuminate\Support\Facades\Route::bind('client', function (string $value): Client {
            return Client::where('id', $value)->orWhere('client_name', $value)->firstOrFail();
        });
    }
}
