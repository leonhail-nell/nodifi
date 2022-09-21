<?php

namespace App\Providers;

use Google\Client;
use Illuminate\Foundation\Application;
use Illuminate\Support\Arr;
use Illuminate\Support\ServiceProvider;

class GoogleDriveServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(Client::class, function (Application $app, array $credentials = []) {
            return tap(new Client(Arr::only($credentials, [
                'client_id',
                'client_secret',
            ])), function (Client $client) use ($credentials) {
                $client->refreshToken(Arr::get($credentials, 'refresh_token'));
            });
        });

        $this->app->singleton('google.client.broker_bible', function (Application $app) {
            return $app->make(Client::class, $app['config']->get('services.google.broker-bible'));
        });
    }
}
