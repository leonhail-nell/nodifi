<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\Credentials\SocietyOne;

use App\Nodifi\Lenders\Credentials\Credentials;
use Illuminate\Support\Arr;

/**
 * @property-read  string  $aggregatorId
 * @property-read  string  $apiKey
 * @property-read  string  $brokerId
 */
abstract class SocietyOne extends Credentials
{
    protected string $aggregatorId;

    protected string $brokerId;

    protected string $apiKey;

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
