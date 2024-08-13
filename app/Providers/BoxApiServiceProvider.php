<?php

namespace App\Providers;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\JWT\Signer\Rsa\Sha256;

class BoxApiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Configuration::class, function (Application $app) {
            return Configuration::forSymmetricSigner(new Sha256(), InMemory::file(
                $app['config']->get('boxapi.private_key_file'),
                $app['config']->get('boxapi.passphrase'),
            ));
        });
    }
}
