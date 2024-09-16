<?php

declare(strict_types=1);

use App\AccountSettings\Integrations\CredentialsAdapters\FinanceOneCredentialsAdapter;
use App\Enums\ConnectorTypeSlug;
use App\Lenders\Integrations\FinanceOne\Enum\Aggregator;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('LenderConnectors');

beforeEach(function () {
    $this->adapter = app(FinanceOneCredentialsAdapter::class);
});

it('gets the fields from finance one credentials', function () {
    $credentials = Connector::factory()->financeOne()->create();

    expect(collect($this->adapter->toFields($credentials->type, $credentials))->pluck('name')->toArray())->toEqualCanonicalizing([
        'broker-id',
        'aggregator',
    ]);
});

it('creates credentials', function () {
    $credentials = $this->adapter->toCredentials(
        ConnectorType::firstWhere('slug', ConnectorTypeSlug::FinanceOne->value),
        [
            'broker-id' => 'foo@bar.com',
            'aggregator' => Aggregator::Plan->value,
        ],
    );

    expect($credentials)
        ->brokerId->toBe('foo@bar.com')
        ->aggregator->toBe(Aggregator::Plan);
});
