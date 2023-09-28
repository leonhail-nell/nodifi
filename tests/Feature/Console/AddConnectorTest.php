<?php

namespace Tests\Feature\Console;

use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\ParallelTesting;
use Illuminate\Support\Str;
use Stancl\Tenancy\Database\Models\Tenant;
use Tests\Concerns\CreatesTenants;
use Tests\TestCase;

/**
 * @group Slow
 * @group Lenders
 * @group LenderConnectors
 */
class AddConnectorTest extends TestCase
{
    use CreatesTenants;
    use RefreshDatabase;

    protected Tenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'tenancy.create_database' => true,
            'tenancy.delete_database_after_tenant_deletion' => true,
        ]);

        $this->tenant = $this->createTenant([
            'id' => 'tenantconnector'.Str::random(4).ParallelTesting::token(),
        ], domain: Str::random(10).'.nodifi.test', createDatabase: true);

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
    public function it_can_add_a_new_connector_by_user_id(): void
    {
        $this->artisan('tenants:migrate', [
            '--tenants' => $this->tenant->id,
        ]);

        $this->artisan('tenants:seed', [
            '--tenants' => $this->tenant->id,
            '--class' => DatabaseSeeder::class,
        ]);

        /** @var \App\User $user */
        $user = $this->tenant->run(fn () => User::factory()->active()->create());

        $this
            ->artisan('tenants:add-connector')
            ->expectsQuestion('Which tenant do you need to add a connector for?', $this->tenant->id)
            ->expectsQuestion('What user are you adding a connector for (id or email)?', $user->id)
            ->expectsQuestion('What connector type are you adding?', 'Now Finance Submission')
            ->expectsQuestion('What is the token-key value?', 'the test token key')
            ->assertExitCode(0);

        $this->tenant->run(function () use ($user) {
            tap($user->ownedConnectors, function (Collection $connectors) {
                $this->assertSame(1, $connectors->count());

                $this->assertSame(ConnectorType::NOW_FINANCE, $connectors->first()->type->slug);
                $this->assertEqualsCanonicalizing([
                    'token_key' => 'the test token key',
                ], $connectors->first()->settings->toArray());

                $this->assertSame('the test token key', $connectors->first()->settings->tokenKey);
            });
        });
    }

    /** @test */
    public function it_can_add_a_new_connector_by_user_email(): void
    {
        $this->artisan('tenants:migrate', [
            '--tenants' => $this->tenant->id,
        ]);

        $this->artisan('tenants:seed', [
            '--tenants' => $this->tenant->id,
            '--class' => DatabaseSeeder::class,
        ]);

        /** @var \App\User $user */
        $user = $this->tenant->run(fn () => User::factory()->active()->create());

        $this
            ->artisan('tenants:add-connector')
            ->expectsQuestion('Which tenant do you need to add a connector for?', $this->tenant->id)
            ->expectsQuestion('What user are you adding a connector for (id or email)?', $user->email)
            ->expectsQuestion('What connector type are you adding?', 'Plenti Submission - Unsecured')
            ->expectsQuestion('What is the partner-id value?', 'the test partner id value')
            ->expectsQuestion('What is the broker-email value?', 'michael.dyrynda@nodifi.test')
            ->assertExitCode(0);

        $this->tenant->run(function () use ($user) {
            tap($user->ownedConnectors, function (Collection $connectors) {
                $this->assertSame(1, $connectors->count());

                tap($connectors->first(), function (Connector $connector) {
                    $this->assertSame(ConnectorType::PLENTI_UNSECURED, $connector->type->slug);
                    $this->assertEqualsCanonicalizing([
                        'partner_id' => 'the test partner id value',
                        'experience' => 'PersonalLoanBroker',
                        'broker_email' => 'michael.dyrynda@nodifi.test',
                    ], $connector->settings->toArray());

                    $this->assertSame('PersonalLoanBroker', $connector->settings->experience());
                    $this->assertSame('the test partner id value', $connector->settings->partnerId);
                    $this->assertSame('michael.dyrynda@nodifi.test', $connector->settings->brokerEmail);
                });
            });
        });
    }

    /** @test */
    public function it_identifies_a_tenant_without_encryption_key(): void
    {
        $this->tenant->update([
            'tenant_key' => null,
        ]);

        $this
            ->artisan('tenants:add-connector')
            ->expectsQuestion('Which tenant do you need to add a connector for?', $this->tenant->id)
            ->assertExitCode(1);
    }
}
