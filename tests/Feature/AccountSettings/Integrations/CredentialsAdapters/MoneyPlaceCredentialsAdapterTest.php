<?php

declare(strict_types=1);

use App\AccountSettings\Integrations\CredentialsAdapters\MoneyPlaceCredentialsAdapter;
use App\Enums\ConnectorTypeSlug;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('LenderConnectors');

beforeEach(function () {
    $this->adapter = app(MoneyPlaceCredentialsAdapter::class);
});

it('gets the fields from moneyplace credentials', function () {
    $credentials = Connector::factory()->moneyPlace()->create();

    expect(collect($this->adapter->toFields($credentials->type, $credentials))->pluck('name')->toArray())->toEqualCanonicalizing([
        'broker-code',
    ]);
});

it('creates credentials', function () {
    $credentials = $this->adapter->toCredentials(
        ConnectorType::firstWhere('slug', ConnectorTypeSlug::MoneyPlace->value),
        [
            'broker-code' => 'Foobar',
        ],
    );

    expect($credentials)
        ->brokerCode->toBe('Foobar');
});
