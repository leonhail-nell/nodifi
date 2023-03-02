<?php

namespace Tests\Feature\Console;

use App\Lenders\Integrations\NowFinance\Credentials\Unsecured as NowFinanceUnsecured;
use App\Models\Application\Connector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Stancl\Tenancy\Tenant;
use Tests\TestCase;

/**
 * @group Slow
 * @group LenderConnectors
 */
class SetTenantKeyTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'tenancy.create_database' => true,
            'tenancy.delete_database_after_tenant_deletion' => true,
        ]);

        $this->tenant = tenancy()->create(Str::random(10).'.nodifi.test', ['name' => 'Tenant Key']);

        $this->beforeApplicationDestroyed(fn () => $this->tenant->delete());
    }

    protected function tearDown(): void
    {
        config([
            'tenancy.create_database' => false,
            'tenancy.delete_database_after_tenant_deletion' => false,
        ]);

        parent::tearDown();
    }

    /** @test */
    public function it_sets_a_new_tenant_key_for_a_tenant_without_one()
    {
        $this->markTestSkipped('weird transaction issue');

        $this->tenant->deleteKey('tenant_key'); // Because the tenant_key is set when tenant is created

        $this
            ->artisan('tenants:set-key')
            ->expectsQuestion('Which tenant do you need to set credentials for?', $this->tenant->id)
            ->assertExitCode(0);

        $this->assertNotNull($this->tenant->tenant_key);
    }

    /** @test */
    public function it_updates_an_existing_tenant_key()
    {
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
    }

    /** @test */
    public function it_cycles_credentials_when_updating_tenant_key()
    {
        $this->artisan('tenants:migrate', [
            '--tenants' => $this->tenant->id,
        ]);

        $originalKey = $this->tenant->tenant_key;

        $this->assertNotNull($originalKey);

        $connector = $this->tenant->run(fn () => factory(Connector::class)->states('active', 'now-finance')->create([
            'settings' => NowFinanceUnsecured::make([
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
    }
}
