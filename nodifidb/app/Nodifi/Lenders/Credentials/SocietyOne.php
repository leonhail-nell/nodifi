<?php

namespace App\Nodifi\Lenders\Credentials;

use Illuminate\Support\Arr;

/**
 * @property-read  ?string  $aggregatorId
 * @property-read  ?string  $brokerId
 * @property-read  ?string  $apiKey
 */
class SocietyOne extends Credentials
{
    public const LENDER_QUOTE_ALGORITHM = 'api-personal-society-one';

    protected ?string $aggregatorId;

    protected ?string $brokerId;

    protected ?string $apiKey;

    public static function default(): Credentials
    {
        return static::make(Arr::only(config('services.society-one'), [
            'aggregator-id',
            'broker-id',
            'api-key',
        ]));
    }

    public static function rules(): array
    {
        return [
            'aggregator-id' => ['required'],
            'broker-id' => ['required'],
            'api-key' => ['required'],
        ];
    }
}
