<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Credentials;

use App\Lenders\Credentials\Credentials;
use Illuminate\Support\Arr;

/**
 * @property-read  string  $brokerCode
 */
class MoneyPlace extends Credentials
{
    public const LENDER_QUOTE_ALGORITHM = 'api-money-place';

    protected string $brokerCode;

    public function __construct(array $credentials = [])
    {
        parent::__construct([
            'broker-code' => Arr::get($credentials, 'broker-code'),
        ]);
    }

    public static function attributes(): array
    {
        return [
            'broker-code' => 'API Access Code',
        ];
    }

    public static function default(): self
    {
        return static::make(Arr::only(config('services.money-place'), [
            'broker-code',
        ]));
    }

    public static function rules(): array
    {
        return [
            'broker-code' => ['required'],
        ];
    }

    public function toArray()
    {
        return [
            'broker_code' => $this->brokerCode,
        ];
    }
}
