<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Credentials;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Credentials\Testers\CredentialsTester as BaseCredentialsTester;
use Illuminate\Support\Arr;

/**
 * @property-read  string  $aggregatorId
 * @property-read  string  $apiKey
 * @property-read  string  $brokerId
 */
class SocietyOne extends Credentials
{
    public const LENDER_QUOTE_ALGORITHM = 'api-personal-society-one';

    protected string $aggregatorId;

    protected string $brokerId;

    protected string $apiKey;

    public static function attributes(): array
    {
        return [
            'aggregator-id' => 'aggregator ID',
            'broker-id' => 'broker ID',
            'api-key' => 'API key',
        ];
    }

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

    public function makeTester(): BaseCredentialsTester
    {
        return new SocietyOneCredentialTester($this);
    }
}
