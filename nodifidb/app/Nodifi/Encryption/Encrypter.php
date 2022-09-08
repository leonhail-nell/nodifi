<?php

namespace App\Nodifi\Encryption;

use Illuminate\Contracts\Config\Repository;
use Illuminate\Encryption\Encrypter as BaseEncrypter;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use RuntimeException;
use Stancl\Tenancy\TenantManager;

class Encrypter extends BaseEncrypter
{
    public function __construct(Repository $config, TenantManager $tenantManager)
    {
        $tenant = $tenantManager->getTenant();

        parent::__construct($this->parseKey($tenant->data ?: []), $config->get('app.cipher'));
    }

    /**
     * Parse the tenant encryption key.
     */
    protected function parseKey(array $config): string
    {
        if (Str::startsWith($key = $this->key($config), $prefix = 'base64:')) {
            $key = base64_decode(Str::after($key, $prefix));
        }

        return $key;
    }

    /**
     * Extract the encryption key from the tenant data.
     *
     * @throws \RuntimeException
     */
    protected function key(array $config): string
    {
        return tap(Crypt::decryptString(Arr::get($config, 'tenant_key')), function ($key) {
            throw_if(empty($key), new RuntimeException(
                'No tenant encryption key has been specified.'
            ));
        });
    }
}
