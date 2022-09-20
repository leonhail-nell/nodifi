<?php

namespace App\Nodifi\Lenders\Credentials\Concerns;

use App\Nodifi\Encryption\Encrypter;
use Illuminate\Support\Facades\App;

trait SecuresCredentials
{
    public function lock(): string
    {
        return App::make(Encrypter::class)->encrypt(serialize($this));
    }

    public static function unlock(string $credentials): self
    {
        return unserialize(App::make(Encrypter::class)->decrypt($credentials));
    }
}
