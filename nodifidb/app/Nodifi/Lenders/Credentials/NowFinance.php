<?php

namespace App\Nodifi\Lenders\Credentials;

use Illuminate\Support\Arr;

/**
 * @property-read  ?string  $tokenKey
 */
class NowFinance extends Credentials
{
    protected ?string $tokenKey;

    public static function default(): self
    {
        return static::make(Arr::only(config('services.now-finance'), [
            'token-key',
        ]));
    }

    public function rules(): array
    {
        return [
            'token-key' => ['required'],
        ];
    }
}
