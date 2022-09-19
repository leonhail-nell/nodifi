<?php

namespace App\Console\Commands;

use App\Console\Commands\Concerns\InteractsWithTenants;
use App\Models\Application\Connector;
use App\Nodifi\Lenders\Credentials\Credentials;
use Illuminate\Console\Command;
use Illuminate\Encryption\Encrypter as IlluminateEncrypter;
use Illuminate\Support\Facades\Crypt;
use Stancl\Tenancy\Tenant;
use Throwable;

class SetTenantKey extends Command
{
    use InteractsWithTenants;

    protected $signature = 'tenants:set-key';

    protected $description = "Create or update the tenant's encryption key. When updating, also updates encrypted tenant values.";

    protected Tenant $tenant;

    public function handle()
    {
        try {
            $this->tenant = $this->askForTenant('Which tenant do you need to set credentials for?');
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return 1;
        }

        if ($this->tenant->tenant_key) {
            $this->updateTenantKey();

            return 0;
        }

        $this->createTenantKey();
    }

    private function updateTenantKey()
    {
        // If the tenant key already exists, we must first decrypt any existing
        // encrypted values so that we can then encrypt the credentials with
        // the new key before updating the tenant record with the new key.
        $key = $this->generateKey();

        $this->info('Generated new key');

        // We need to use the Nodifi encrypter that is resolved from the container
        // for decrypting the existing credentials with the existing tenant key,
        // and use a new encrypter instance to update the stored credentials.
        Credentials::encryptWith(new IlluminateEncrypter($key, config('app.cipher')));

        $this->info('Re-encrypting existing encrypted values');

        // When cycling the tenant key any tenant resources that are encrypted with
        // the key should be cycled within the following closure. If they aren't
        // updated at this time, the encrypted valuess will be irrecoverable.
        $this->tenant->run(function () {
            $this->cycleConnectorCredentials();
        });

        // Lastly, update the tenant key with the newly-generated value.
        // We use the default application encrypter for this process.
        $this->tenant->put('tenant_key', Crypt::encryptString('base64:'.base64_encode($key)));

        $this->info("Updated tenant `{$this->tenant->id}` with new key!");

        Credentials::encryptWith(null);
    }

    private function createTenantKey()
    {
        $this->tenant->put('tenant_key', Crypt::encryptString('base64:'.base64_encode($this->generateKey())));

        $this->info('Generated key for tenant!');
    }

    private function generateKey()
    {
        return IlluminateEncrypter::generateKey(config('app.cipher'));
    }

    private function cycleConnectorCredentials()
    {
        Connector::each(fn (Connector $connector) => $connector->update([
            'settings' => $connector->settings,
        ]));
    }
}
