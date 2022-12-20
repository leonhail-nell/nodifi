<?php

namespace App\Nodifi\Lenders\Credentials\Morris;

use App\Nodifi\Lenders\Credentials\Credentials;
use Illuminate\Support\Arr;

class Asset extends Morris
{
    public const LENDER_QUOTE_ALGORITHM = 'nod-asset-morris';

    public static function default(): Credentials
    {
        return static::make(Arr::only(config('services.morris'), [
            'broker-name',
            'broker-email',
            'broker-phone',
        ]));
    }
}
