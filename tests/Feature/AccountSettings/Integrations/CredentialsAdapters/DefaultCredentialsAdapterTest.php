<?php

declare(strict_types=1);

use App\AccountSettings\Integrations\CredentialsAdapters\DefaultCredentialsAdapter;
use App\Enums\ConnectorTypeSlug;
use App\Lenders\Integrations\FinanceOne\Enum\Aggregator;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('LenderConnectors');

beforeEach(function () {
    $this->adapter = app(DefaultCredentialsAdapter::class);
});

it("can resolve the fields of a connector type by looking at the credential's validation meta", function (ConnectorTypeSlug $connectorType, array $expected) {
    $fields = $this->adapter->toFields(ConnectorType::firstWhere('slug', $connectorType));

    expect(collect($fields)->toArray())->toEqualCanonicalizing($expected);
})->with([
    'Finance One' => [
        ConnectorTypeSlug::FinanceOne,
        [
            [
                'type' => 'Password',
                'label' => 'Broker Id',
                'name' => 'broker-id',
                'value' => '',
                'options' => [],
                'placeholder' => '',
            ],
            [
                'type' => 'Password',
                'label' => 'Aggregator',
                'name' => 'aggregator',
                'value' => '',
                'options' => [],
                'placeholder' => '',
            ],
        ],
    ],
    'Society One' => [
        ConnectorTypeSlug::SocietyOne,
        [
            [
                'type' => 'Password',
                'label' => 'Aggregator Id',
                'name' => 'aggregator-id',
                'value' => '',
                'options' => [],
                'placeholder' => '',
            ],
            [
                'type' => 'Password',
                'label' => 'Broker Id',
                'name' => 'broker-id',
                'value' => '',
                'options' => [],
                'placeholder' => '',
            ],
            [
                'type' => 'Password',
                'label' => 'Api Key',
                'name' => 'api-key',
                'value' => '',
                'options' => [],
                'placeholder' => '',
            ],
        ],
    ],
]);

it('doesnt populates the field values from a connector as they are confidential', function () {
    $fields = $this->adapter->toFields(
        connectorType: ConnectorType::firstWhere('slug', ConnectorTypeSlug::FinanceOne),
        connector: Connector::factory()->financeOne()->create(),
    );

    expect(collect($fields)->pluck('value')->toArray())->toEqualCanonicalizing([
        '',
        '',
    ]);

    expect(collect($fields)->pluck('placeholder')->toArray())->toEqualCanonicalizing([
        '••••••••',
        '••••••••',
    ]);
});

it('handles mismatched connector/connector type gracefully', function () {
    $fields = $this->adapter->toFields(
        connectorType: ConnectorType::firstWhere('slug', ConnectorTypeSlug::Wisr),
        connector: Connector::factory()->financeOne()->create(),
    );

    expect(collect($fields)->pluck('value')->toArray())->toEqualCanonicalizing([
        '',
        '',
    ]);
});

it('converts a payload to credentials by passing the payload through to the correct credentials object', function (ConnectorTypeSlug $connectorType, array $payload) {
    $credentials = $this->adapter->toCredentials(ConnectorType::firstWhere('slug', $connectorType), $payload);

    expect($credentials->toArray())->toEqualCanonicalizing($payload);
})->with([
    'Finance One' => [
        ConnectorTypeSlug::FinanceOne,
        [
            'broker-id' => 'foo',
            'aggregator' => Aggregator::Nodifi->value,
        ],
    ],
    'Society One' => [
        ConnectorTypeSlug::SocietyOne,
        [
            'aggregator-id' => 'foo',
            'broker-id' => 'bar',
            'api-key' => 'baz',
        ],
    ],
]);
