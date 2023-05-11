<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Credentials\Consumer;

use App\Lenders\Integrations\Pepper\Credentials\Pepper as BasePepper;
use Illuminate\Support\Arr;

/**
 * @property-read  string  $clientId
 * @property-read  string  $clientSecret
 * @property-read  string  $loanWriter
 * @property-read  int  $merchant
 */
class Pepper extends BasePepper
{
    public static function default(): self
    {
        return static::make(Arr::only(config('services.pepper.consumer'), [
            'loan-writer',
            'merchant',
        ]));
    }
}
