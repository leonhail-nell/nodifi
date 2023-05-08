<?php

namespace App\Providers;

use Illuminate\Encryption\Encrypter;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Stancl\Tenancy\Events\SavingTenant;
use Stancl\Tenancy\Events\TenantCreated;

class TenantEncryptionProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Ensure that a tenant encryption key is created at any time when a tenant is created.
        Event::listen(TenantCreated::class, function (TenantCreated $event) {
            $event->tenant->update([
                'tenant_key' => $this->encrypt($this->generateKey()),
            ]);
        });

        Event::listen(SavingTenant::class, function (SavingTenant $event) {
            if ($event->tenant->isDirty('tenant_key')) {
                $event->tenant->tenant_key = $this->encrypt($event->tenant->tenant_key);
            }
        });
    }

    protected function encrypt(?string $string): ?string
    {
        if (is_null($string)) {
            return $string;
        }

        $string = rescue(fn () => Crypt::decryptString($string), $string, report: false);

        return Crypt::encryptString($string);
    }

    private function generateKey(): string
    {
        return 'base64:'.base64_encode(
            Encrypter::generateKey($this->app['config']->get('app.cipher'))
        );
    }
}
