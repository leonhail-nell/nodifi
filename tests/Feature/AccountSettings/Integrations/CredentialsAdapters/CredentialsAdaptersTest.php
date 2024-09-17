<?php

declare(strict_types=1);

use App\AccountSettings\Integrations\CredentialsAdapters\FinanceOneCredentialsAdapter;
use App\AccountSettings\Integrations\CredentialsAdapters\Money3CredentialsAdapter;
use App\AccountSettings\Integrations\CredentialsAdapters\MoneyPlaceCredentialsAdapter;
use App\AccountSettings\Integrations\CredentialsAdapters\MorrisCredentialsAdapter;
use App\AccountSettings\Integrations\CredentialsAdapters\PepperCredentialsAdapter;
use App\AccountSettings\Integrations\CredentialsAdapters\PlentiCredentialsAdapter;
use App\AccountSettings\Integrations\CredentialsAdapters\SocietyOneCredentialsAdapter;
use App\AccountSettings\Integrations\CredentialsAdapters\WestpacCredentialsAdapter;
use App\Enums\ConnectorTypeSlug;
use App\Lenders\Integrations\FinanceOne\Enum\Aggregator;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('LenderConnectors');

beforeEach(function () {
    $this->adapter = app(FinanceOneCredentialsAdapter::class);
});

it('gets the fields from finance one credentials', function (
    string $adapter,
    string $factory,
    array $expectedFields,
) {
    $adapter = app($adapter);

    $credentials = Connector::factory()->{$factory}()->create();

    expect(collect($adapter->toFields($credentials->type, $credentials))->pluck('name')->toArray())
        ->toEqualCanonicalizing($expectedFields);
})->with([
    'Capital' => [
        WestpacCredentialsAdapter::class,
        'capital',
        [
            'client-id',
            'client-password',
        ],
    ],
    'FinanceOne' => [
        FinanceOneCredentialsAdapter::class,
        'financeOne',
        [
            'broker-id',
            'aggregator',
        ],
    ],
    'Money3' => [
        Money3CredentialsAdapter::class,
        'money3',
        [
            'broker-id',
            'broker-firstname',
            'broker-lastname',
            'company-id',
            'company-name',
        ],
    ],
    'MoneyPlace' => [
        MoneyPlaceCredentialsAdapter::class,
        'moneyPlace',
        [
            'broker-code',
        ],
    ],
    'Morris' => [
        MorrisCredentialsAdapter::class,
        'morrisDirect',
        [
            'broker-name',
            'broker-phone',
            'broker-email',
        ],
    ],
    'Pepper' => [
        PepperCredentialsAdapter::class,
        'pepperConsumer',
        [
            'loan-writer',
            'merchant',
        ],
    ],
    'Plenti' => [
        PlentiCredentialsAdapter::class,
        'plentiSecured',
        [
            'partner-id',
            'broker-email',
        ],
    ],
    'SocietyOne' => [
        SocietyOneCredentialsAdapter::class,
        'societyOne',
        [
            'broker-id',
            'aggregator-id',
            'api-key',
        ],
    ],
    'Westpac' => [
        WestpacCredentialsAdapter::class,
        'westpac',
        [
            'client-id',
            'client-password',
        ],
    ],
]);

it('creates credentials', function (
    string $adapter,
    ConnectorTypeSlug $connectorType,
    array $payload,
    array $expected,
) {
    $adapter = app($adapter);

    $credentials = $adapter->toCredentials(
        ConnectorType::firstWhere('slug', $connectorType),
        $payload,
    );

    expect($credentials->toArray())->toEqual($expected);
})->with([
    'Capital' => [
        WestpacCredentialsAdapter::class,
        ConnectorTypeSlug::Capital,
        [
            'client-id' => 'foo',
            'client-password' => 'bar',
        ],
        [
            'client-id' => 'foo',
            'client-password' => 'bar',
            'user-id' => 'foo',
        ],
    ],
    'FinanceOne' => [
        FinanceOneCredentialsAdapter::class,
        ConnectorTypeSlug::FinanceOne,
        [
            'broker-id' => 'foo@bar.com',
            'aggregator' => Aggregator::Plan->value,
        ],
        [
            'broker-id' => 'foo@bar.com',
            'aggregator' => Aggregator::Plan->value,
        ],
    ],
    'Money3' => [
        Money3CredentialsAdapter::class,
        ConnectorTypeSlug::Money3,
        [
            'broker-id' => '1234',
            'broker-firstname' => 'ipsum',
            'broker-lastname' => 'dolor',
            'company-id' => '12345',
            'company-name' => 'amet',
        ],
        [
            'broker_id' => 1234,
            'broker_firstname' => 'ipsum',
            'broker_lastname' => 'dolor',
            'company_id' => 12345,
            'company_name' => 'amet',
        ],
    ],
    'MoneyPlace' => [
        MoneyPlaceCredentialsAdapter::class,
        ConnectorTypeSlug::MoneyPlace,
        [
            'broker-code' => 'foo',
        ],
        [
            'broker_code' => 'foo',
        ],
    ],
    'Morris' => [
        MorrisCredentialsAdapter::class,
        ConnectorTypeSlug::Morris,
        [
            'broker-name' => 'lorem',
            'broker-phone' => '11111111',
            'broker-email' => 'foo@bar.baz',
        ],
        [
            'broker-name' => 'lorem',
            'broker-phone' => '11111111',
            'broker-email' => 'foo@bar.baz',
        ],
    ],
    'Pepper' => [
        PepperCredentialsAdapter::class,
        ConnectorTypeSlug::Pepper,
        [
            'loan-writer' => 'blah@blah.blah',
            'merchant' => '324563',
        ],
        [
            'loan_writer' => 'blah@blah.blah',
            'merchant' => 324563,
        ],
    ],
    'Plenti' => [
        PlentiCredentialsAdapter::class,
        ConnectorTypeSlug::PlentiSecured,
        [
            'partner-id' => 'lorem',
            'broker-email' => 'foo@bar.baz',
        ],
        [
            'partner_id' => 'lorem',
            'broker_email' => 'foo@bar.baz',
            'experience' => 'Standard',
        ],
    ],
    'SocietyOne' => [
        SocietyOneCredentialsAdapter::class,
        ConnectorTypeSlug::SocietyOne,
        [
            'broker-id' => 'foo',
            'aggregator-id' => 'bar',
            'api-key' => 'baz',
        ],
        [
            'broker_id' => 'foo',
            'aggregator_id' => 'bar',
            'api_key' => 'baz',
        ],
    ],
    'Westpac' => [
        WestpacCredentialsAdapter::class,
        ConnectorTypeSlug::Westpac,
        [
            'client-id' => 'foo',
            'client-password' => 'bar',
        ],
        [
            'client-id' => 'foo',
            'client-password' => 'bar',
            'user-id' => 'foo',
        ],
    ],
]);
