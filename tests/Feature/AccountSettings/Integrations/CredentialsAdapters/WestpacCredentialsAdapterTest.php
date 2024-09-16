<?php

declare(strict_types=1);

use App\AccountSettings\Integrations\CredentialsAdapters\WestpacCredentialsAdapter;
use App\Enums\ConnectorTypeSlug;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('LenderConnectors');

beforeEach(function () {
    $this->adapter = app(WestpacCredentialsAdapter::class);
});

it('gets the fields from westpac credentials', function () {
    $credentials = Connector::factory()->westpac()->create();

    expect(collect($this->adapter->toFields($credentials->type, $credentials))->pluck('name')->toArray())->toEqualCanonicalizing([
        'client-id',
        'client-password',
    ]);
});

it('gets the fields from capital credentials', function () {
    $credentials = Connector::factory()->capital()->create();

    expect(collect($this->adapter->toFields($credentials->type, $credentials))->pluck('name')->toArray())->toEqualCanonicalizing([
        'client-id',
        'client-password',
    ]);
});

it('creates credentials from an email and password', function () {
    $credentials = $this->adapter->toCredentials(
        ConnectorType::firstWhere('slug', ConnectorTypeSlug::Westpac->value),
        [
            'client-id' => 'foo@bar.com',
            'client-password' => 'password123',
        ],
    );

    expect($credentials)
        ->clientId->toBe('foo@bar.com')
        ->clientPassword->toBe('password123')
        ->userId->toBe('foo@bar.com');
});
