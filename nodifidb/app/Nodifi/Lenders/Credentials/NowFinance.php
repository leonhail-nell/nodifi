<?php

namespace App\Nodifi\Lenders\Credentials;

use Illuminate\Support\Arr;

/**
 * @property-read  ?string  $tokenKey
 */
class NowFinance extends Credentials
{
    public const LENDER_QUOTE_ALGORITHM = 'api-personal-now-finance';

    protected ?string $tokenKey;

    public static function default(): self
    {
        return static::make(Arr::only(config('services.now-finance'), [
            'token-key',
        ]));
    }

    public static function rules(): array
    {
        return [
            'token-key' => ['required'],
        ];
    }
}
