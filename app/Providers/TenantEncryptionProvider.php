<?php

namespace App\Providers;

use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Stancl\Tenancy\Events\TenantCreated;

class TenantEncryptionProvider extends ServiceProvider
{
    public function boot()
    {
        // Ensure that a tenant encryption key is created at any time when a tenant is created.
        Event::listen(TenantCreated::class, function (TenantCreated $event) {
            $event->tenant->update([
                'tenant_key' => Crypt::encryptString('base64:'.base64_encode(
                    Encrypter::generateKey($this->app['config']->get('app.cipher'))
                )),
            ]);
        });
    }
}
