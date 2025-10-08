<?php

namespace App\Providers;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;

class DynamicConfigServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Config::set('services.stripe.stripe_public_key', getvalue('stripe_public_key'));
        Config::set('services.stripe.stripe_secret_key', getvalue('stripe_secret_key'));
        Config::set('services.google.client_id', getvalue('google_client_id'));
        Config::set('services.google.client_secret', getvalue('google_client_secret'));



        
    }
}
