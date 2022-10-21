<?php

namespace App\Providers;

use Google\Client;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Foundation\Application;
use Illuminate\Support\Arr;
use Illuminate\Support\ServiceProvider;

class GoogleDriveServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public function register()
    {
        $this->app->bind(Client::class, function (Application $app, array $credentials = []) {
            $credentials = $credentials ?: $app['config']->get('services.google');

            return tap(new Client(Arr::only($credentials, [
                'client_id',
                'client_secret',
            ])), function (Client $client) use ($credentials) {
                $client->refreshToken(Arr::get($credentials, 'refresh_token'));
            });
        });
    }
}
