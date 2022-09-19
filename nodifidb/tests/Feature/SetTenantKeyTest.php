<?php

namespace Tests\Feature;

use App\Models\Application\Connector;
use App\Nodifi\Lenders\Credentials\NowFinance\Personal as NowFinancePersonal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * @group Slow
 * @group LenderConnectors
 */
class SetTenantKeyTest extends TestCase
{
    use RefreshDatabase;

    protected $connectionsToTransact = [
        'central',
    ];

    /** @test */
    public function it_sets_a_new_tenant_key_for_a_tenant_without_one()
    {
        $tenant = tenancy()->create(Str::random(10).'.nodifi.test', ['name' => 'Tenant Key']);
        $tenant->deleteKey('tenant_key'); // Because the tenant_key is set when tenant is created

        $this
            ->artisan('tenants:set-key')
            ->expectsQuestion('Which tenant do you need to set credentials for?', $tenant->id)
            ->assertExitCode(0);

        $this->assertNotNull($tenant->tenant_key);

        $tenant->delete();
    }

    /** @test */
    public function it_updates_an_existing_tenant_key()
    {
        config([
            'tenancy.create_database' => true,
            'tenancy.delete_database_after_tenant_deletion' => true,
        ]);

        $tenant = tenancy()->create(Str::random(10).'.nodifi.test', ['name' => 'Tenant Key']);

        $this->artisan('tenants:migrate', [
            '--tenants' => $tenant->id,
        ]);

        $originalKey = $tenant->tenant_key;

        $this->assertNotNull($originalKey);

        $this
            ->artisan('tenants:set-key')
            ->expectsQuestion('Which tenant do you need to set credentials for?', $tenant->id)
            ->assertExitCode(0);

        $this->assertNotSame(tenancy()->find($tenant->id)->tenant_key, $originalKey);

        // Clean up after this test to avoid dangling database
        $tenant->delete();
    }

    /** @test */
    public function it_cycles_credentials_when_updating_tenant_key()
    {
        config([
            'tenancy.create_database' => true,
            'tenancy.delete_database_after_tenant_deletion' => true,
        ]);

        $tenant = tenancy()->create(Str::random(10).'.nodifi.test', ['name' => 'Tenant Key']);

        $this->artisan('tenants:migrate', [
            '--tenants' => $tenant->id,
        ]);

        $originalKey = $tenant->tenant_key;

        $this->assertNotNull($originalKey);

        $connector = $tenant->run(fn () => factory(Connector::class)->states('active', 'now-finance')->create([
            'settings' => NowFinancePersonal::make([
                'token-key' => 'the cycled token key',
            ]),
        ]));

        $this
            ->artisan('tenants:set-key')
            ->expectsQuestion('Which tenant do you need to set credentials for?', $tenant->id)
            ->assertExitCode(0);

        tenancy()->find($tenant->id)->run(function () use ($connector) {
            $this->assertSame('the cycled token key', $connector->fresh()->settings->tokenKey);
        });

        // Clean up after this test to avoid dangling database
        $tenant->delete();
    }
}
