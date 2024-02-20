<?php

namespace App\Nodifi\Encryption;

use App\Tenant;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Encryption\Encrypter as BaseEncrypter;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use RuntimeException;
use Stancl\Tenancy\Tenancy;

class Encrypter extends BaseEncrypter
{
    protected Tenant $tenant;

    public function __construct(
        protected Repository $config,
        protected Tenancy $tenancy,
    ) {
        $this->tenant = $this->tenancy->tenant;

        parent::__construct(
            $this->parseKey($this->tenant->tenant_key ?: ''),
            $config->get('app.cipher')
        );
    }

    /**
     * Parse the tenant encryption key.
     */
    protected function parseKey(string $key): string
    {
        if (Str::startsWith($key = $this->key($key), $prefix = 'base64:')) {
            $key = base64_decode(Str::after($key, $prefix));
        }

        return $key;
    }

    /**
     * Extract the encryption key from the tenant data.
     *
     * @throws \RuntimeException
     */
    protected function key(string $key): string
    {
        return tap(Crypt::decryptString($key), function ($key) {
            throw_if(empty($key), new RuntimeException(
                'No tenant encryption key has been specified.'
            ));
        });
    }
}
