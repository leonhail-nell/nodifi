<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\Credentials\NowFinance;

use App\Nodifi\Lenders\Credentials\Credentials;
use Illuminate\Support\Arr;

/**
 * @property-read  string  $tokenKey
 */
abstract class NowFinance extends Credentials
{
    protected string $tokenKey;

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
