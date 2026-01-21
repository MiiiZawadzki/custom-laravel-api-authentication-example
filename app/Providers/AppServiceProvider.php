<?php

namespace App\Providers;

use App\Services\Authentication\Guards\ClientKeyGuard;
use App\Services\Authentication\Providers\ConfigUserProvider;
use Illuminate\Support\Facades\Auth;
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
        Auth::provider('config_provider', function ($app, array $config) {
            $usersData = collect(config('clients.users'));

            return new ConfigUserProvider($usersData);
        });

        Auth::extend('client_key', function ($app, $name, array $config) {
            return new ClientKeyGuard(
                Auth::createUserProvider($config['provider']),
                config('clients.app_key'),
                $app->make('request')
            );
        });
    }
}
