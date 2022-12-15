<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\Credentials\Concerns;

use App\Nodifi\Encryption\Encrypter;
use Illuminate\Encryption\Encrypter as IlluminateEncrypter;
use Illuminate\Support\Facades\App;

trait SecuresCredentials
{
    protected static ?IlluminateEncrypter $encrypter = null;

    /**
     * This method is used to set the encrypter instance that is used
     * when locking credentials after cycling their encryption key.
     */
    public static function encryptWith(?IlluminateEncrypter $encrypter): void
    {
        static::$encrypter = $encrypter;
    }

    public function lock(): string
    {
        return with(static::$encrypter ?: App::make(Encrypter::class), function (IlluminateEncrypter $encrypter): string {
            return $encrypter->encrypt(serialize($this));
        });
    }

    public static function unlock(string $credentials): self
    {
        return unserialize(App::make(Encrypter::class)->decrypt($credentials));
    }
}
