<?php

namespace App\Lenders\Integrations\Morris\Credentials;

use App\Lenders\Credentials\Credentials;
use Illuminate\Support\Arr;

class Secured extends Morris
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
