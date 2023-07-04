<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Credentials;

use App\Lenders\Credentials\Credentials;
use Illuminate\Support\Arr;

/**
 * @property-read  string  $xApiKey
 * @property-read  string  $brokerId
 */
class FinanceOne extends Credentials
{
    protected string $xApiKey;

    protected string $brokerId;

    public const LENDER_QUOTE_ALGORITHM = 'api-finance-one';

    public function __construct(array $credentials = [])
    {
        parent::__construct([
            'x-api-key' => Arr::get($credentials, 'x-api-key'),
            'broker-id' => Arr::get($credentials, 'broker-id'),
        ]);
    }

    public static function attributes(): array
    {
        return [
            'x-api-key' => 'API key',
            'broker-id' => 'broker ID',
        ];
    }

    public static function default(): self
    {
        return static::make(Arr::only(config('services.finance-one'), [
            'x-api-key',
            'broker-id',
        ]));
    }

    public static function rules(): array
    {
        return [
            'x-api-key' => ['required', 'string'],
            'broker-id' => ['required', 'string'],
        ];
    }

    public function toArray()
    {
        return [
            'x-api-key' => $this->xApiKey,
            'broker-id' => $this->brokerId,
        ];
    }
}
