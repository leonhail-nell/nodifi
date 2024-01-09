<?php

declare(strict_types=1);

namespace Tests\Feature\Console;

use App\Lenders\Integrations\NowFinance\Credentials\NowFinance;
use App\Models\Application\Connector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

uses(
    TestCase::class,
    RefreshDatabase::class,
)->group('Central', 'Slow', 'Lenders', 'LenderConnectors');

beforeEach(function () {
    config([
        'tenancy.create_database' => true,
        'tenancy.delete_database_after_tenant_deletion' => true,
    ]);

    $this->tenant = tenancy()->model()->create([
        'name' => 'Tenant Key',
    ]);

    $this->tenant->createDomain(Str::random(10).'.nodifi.test');
});

afterEach(function () {
    config([
        'tenancy.create_database' => false,
        'tenancy.delete_database_after_tenant_deletion' => false,
    ]);
});

it('sets a new tenant key for a tenant without one', function (): void {
    // Because the tenant_key is set when tenant is created
    $this->tenant->update([
        'tenant_key' => null,
    ]);

    $this
        ->artisan('tenants:set-key')
        ->expectsQuestion('Which tenant do you need to set credentials for?', $this->tenant->id)
        ->assertExitCode(0);

    $this->assertNotNull($this->tenant->fresh()->tenant_key);
});

it('updates an existing tenant key', function (): void {
    $this->artisan('tenants:migrate', [
        '--tenants' => $this->tenant->id,
    ]);

    $originalKey = $this->tenant->tenant_key;

    $this->assertNotNull($originalKey);

    $this
        ->artisan('tenants:set-key')
        ->expectsQuestion('Which tenant do you need to set credentials for?', $this->tenant->id)
        ->assertExitCode(0);

    $this->assertNotSame(tenancy()->find($this->tenant->id)->tenant_key, $originalKey);
});

it('cycles credentials when updating tenant key', function (): void {
    $this->artisan('tenants:migrate', [
        '--tenants' => $this->tenant->id,
    ]);

    $originalKey = $this->tenant->tenant_key;

    $this->assertNotNull($originalKey);

    $connector = $this->tenant->run(fn () => Connector::factory()->active()->nowFinance()->create([
        'settings' => NowFinance::make([
            'token-key' => 'the cycled token key',
        ]),
    ]));

    $this
        ->artisan('tenants:set-key')
        ->expectsQuestion('Which tenant do you need to set credentials for?', $this->tenant->id)
        ->assertExitCode(0);

    tenancy()->find($this->tenant->id)->run(function () use ($connector) {
        $this->assertSame('the cycled token key', $connector->fresh()->settings->tokenKey);
    });
});
