<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\NowFinance\Credentials;

use App\Lenders\Credentials\Credentials;
use Illuminate\Support\Arr;

/**
 * @property-read  string  $tokenKey
 */
class NowFinance extends Credentials
{
    public const LENDER_QUOTE_ALGORITHM = 'api-personal-now-finance';

    protected string $tokenKey;

    public static function attributes(): array
    {
        return [
            'token-key' => 'token key',
        ];
    }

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
