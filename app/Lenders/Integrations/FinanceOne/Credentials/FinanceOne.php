<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Credentials;

use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\FinanceOne\Enum\Aggregator;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

/**
 * @property-read  \App\Lenders\Integrations\FinanceOne\Enum\Aggregator  $aggregator
 * @property-read  string  $brokerId
 */
class FinanceOne extends Credentials
{
    public const LENDER_QUOTE_ALGORITHM = 'api-finance-one';

    protected Aggregator $aggregator;

    protected string $brokerId;

    public function __construct(array $credentials = [])
    {
        parent::__construct([
            'aggregator' => Aggregator::tryFrom(Arr::get($credentials, 'aggregator') ?: '') ?: Aggregator::Nodifi,
            'broker-id' => Arr::get($credentials, 'broker-id'),
        ]);
    }

    public static function attributes(): array
    {
        return [
            'broker-id' => 'Broker ID',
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
            'aggregator' => [Rule::enum(Aggregator::class)],
        ];
    }

    public function makeTester(): CredentialsTester
    {
        return new CredentialsTester($this);
    }

    public function toArray()
    {
        return [
            'aggregator' => $this->aggregator->value,
            'broker-id' => $this->brokerId,
        ];
    }
}
