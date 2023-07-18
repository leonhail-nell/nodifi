<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Credentials;

use App\Lenders\Credentials\Credentials;
use Illuminate\Support\Arr;

/**
 * @property-read  string  $aggregator
 * @property-read  string  $brokerId
 */
class FinanceOne extends Credentials
{
    protected string $aggregator;

    protected string $brokerId;

    public const LENDER_QUOTE_ALGORITHM = 'api-finance-one';

    public function __construct(array $credentials = [])
    {
        parent::__construct([
            'aggregator' => Arr::get($credentials, 'aggregator', 'nodifi'),
            'broker-id' => Arr::get($credentials, 'broker-id'),
        ]);
    }

    public static function attributes(): array
    {
        return [
            'broker-id' => 'broker ID',
        ];
    }

    public static function default(): self
    {
        return static::make(Arr::only(config('services.finance-one'), [
            'broker-id',
        ]));
    }

    public static function rules(): array
    {
        return [
            'broker-id' => ['required', 'string'],
        ];
    }

    public function toArray()
    {
        return [
            'broker-id' => $this->brokerId,
        ];
    }
}
