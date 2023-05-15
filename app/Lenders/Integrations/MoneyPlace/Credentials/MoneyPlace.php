<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Credentials;

use App\Lenders\Credentials\Credentials;
use Illuminate\Support\Arr;

/**
 * @property-read  string  $apiKey
 * @property-read  string  $partnerCode
 * @property-read  string  $brokerCode
 */
abstract class MoneyPlace extends Credentials
{
    protected string $apiKey;

    protected string $partnerCode;

    protected string $brokerCode;

    public function __construct(array $credentials = [])
    {
        parent::__construct([
            'api-key' => Arr::get($credentials, 'api-key'),
            'partner-code' => Arr::get($credentials, 'partner-code'),
            'broker-code' => Arr::get($credentials, 'broker-code'),
        ]);
    }

    public static function default(): self
    {
        return static::make(Arr::only(config('services.money-place'), [
            'api-key',
            'partner-code',
            'broker-code',
        ]));
    }

    public static function rules(): array
    {
        return [
            'api-key' => ['required'],
            'partner-code' => ['required'],
            'broker-code' => ['required'],
        ];
    }

    public function toArray()
    {
        return [
            'api-key' => $this->apiKey,
            'partner_code' => $this->partnerCode,
            'broker_code' => $this->brokerCode,
        ];
    }
}
