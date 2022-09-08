<?php

namespace App\Providers;

use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\ServiceProvider;
use Stancl\Tenancy\Tenant;
use Stancl\Tenancy\TenantManager;

class TenantEncryptionProvider extends ServiceProvider
{
    public function boot()
    {
        // Ensure that a tenant encryption key is created at any time when a tenant is created.
        tenancy()->hook('tenant.creating', function (TenantManager $manager, Tenant $tenant) {
            $tenant->put('tenant_key', Crypt::encryptString('base64:'.base64_encode(
                Encrypter::generateKey(config('app.cipher'))
            )));
        });
    }
}
