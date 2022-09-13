<?php

namespace App\Models\Concerns;

use App\Nodifi\Encryption\Encrypter;
use Illuminate\Support\Facades\App;

trait EncryptedTenantString
{
    protected function encrypter(): Encrypter
    {
        return App::make(Encrypter::class);
    }

    protected function setEncryptedString($value): ?string
    {
        if (is_null($value)) {
            return null;
        }

        return $this->encrypter()->encrypt(json_encode($value));
    }

    protected function getEncryptedString(?string $value)
    {
        if (is_null($value)) {
            return null;
        }

        return json_decode($this->encrypter()->decrypt($value), true);
    }
}
