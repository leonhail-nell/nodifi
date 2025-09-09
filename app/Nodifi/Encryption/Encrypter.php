<?php

namespace App\Nodifi\Encryption;

use Illuminate\Container\Attributes\Config;
use Illuminate\Encryption\Encrypter as BaseEncrypter;
use Illuminate\Support\Str;

class Encrypter extends BaseEncrypter
{
    public function __construct(
        #[Config('app.tenant_key')] $key,
        #[Config('app.cipher')] $cipher,
    ) {
        parent::__construct($this->parseKey($key), $cipher);
    }

    /**
     * Parse the tenant encryption key.
     */
    protected function parseKey(string $key): string
    {
        if (Str::startsWith($key, $prefix = 'base64:')) {
            $key = base64_decode(Str::after($key, $prefix));
        }

        return $key;
    }
}
