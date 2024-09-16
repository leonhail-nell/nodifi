<?php

declare(strict_types=1);

use App\AccountSettings\Integrations\CredentialsAdapters\Money3CredentialsAdapter;
use App\Enums\ConnectorTypeSlug;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('LenderConnectors');

beforeEach(function () {
    $this->adapter = app(Money3CredentialsAdapter::class);
});

it('gets the fields from money3 credentials', function () {
    $credentials = Connector::factory()->money3()->create();

    expect(collect($this->adapter->toFields($credentials->type, $credentials))->pluck('name')->toArray())->toEqualCanonicalizing([
        'broker-id',
        'broker-firstname',
        'broker-lastname',
        'company-id',
        'company-name',
    ]);
});

it('creates credentials', function () {
    $credentials = $this->adapter->toCredentials(
        ConnectorType::firstWhere('slug', ConnectorTypeSlug::Money3->value),
        [
            'broker-id' => 222,
            'broker-firstname' => 'Broker First Name',
            'broker-lastname' => 'Broker Last Name',
            'company-id' => 111,
            'company-name' => 'Company Name',
        ],
    );

    expect($credentials)
        ->brokerId->toBe(222)
        ->brokerFirstname->toBe('Broker First Name')
        ->brokerLastname->toBe('Broker Last Name')
        ->companyId->toBe(111)
        ->companyName->toBe('Company Name');
});
