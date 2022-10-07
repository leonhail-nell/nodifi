<?php

namespace App\Nodifi\Lenders\Credentials\Plenti;

use App\Nodifi\Lenders\Credentials\Credentials;
use Illuminate\Support\Arr;

class Asset extends Plenti
{
    public const LENDER_QUOTE_ALGORITHM = 'nod-asset-plenti';

    public static function default(): Credentials
    {
        $credentials = config('services.plenti');

        return static::make([
            'partner-id' => Arr::get($credentials, 'partner-asset-id'),
            'broker-email' => Arr::get($credentials, 'email'),
        ]);
    }

    public function experience(): string
    {
        return 'Standard';
    }
}
