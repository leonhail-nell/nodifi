<?php

declare(strict_types=1);

namespace Tests;

use App\Models\Application\Group;
use App\Tenant;
use App\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\Tests\TestingSeeder;
use Tests\Concerns\CleansUpTenants;
use Tests\Concerns\CreatesTenants;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\ResolvesTestingActors;

abstract class TenantedDuskTestCase extends DuskTestCase
{
    use HasPayloads;
    use CreatesTenants;
    use CleansUpTenants;
    use ResolvesTestingActors;

    protected function setUp(): void
    {
        parent::setUp();

        $this->beforeInitialisingUniversalTenant();

        $this
            ->migrateCentralDatabase()
            ->createTenantState()
            ->migrateTenantDatabase()
            ->runTenantSeeders()
            ->initialiseTenant();

        $this->afterInitialisingUniversalTenant();
    }

    protected function tearDown(): void
    {
        $this->cleanupTenants();

        parent::tearDown();
    }

    /**
     * Perform any actions before initialising the universal tenant.
     * These actions are carried out against the central database.
     */
    protected function beforeInitialisingUniversalTenant(): void
    {
        // ...
    }

    /**
     * Perform any actions after initialising the universal tenant.
     * These actions run in a transaction on the tenant database.
     */
    protected function afterInitialisingUniversalTenant(): void
    {
        // ...
    }

    private function migrateCentralDatabase(): self
    {
        $this->artisan('migrate');

        return $this;
    }

    private function createTenantState(): self
    {
        if (! TenantDatabaseState::$tenant = Tenant::find(TenantDatabaseState::UNIVERSAL_TENANT_ID)) {
            TenantDatabaseState::$tenant = $this->createTenant([
                'id' => TenantDatabaseState::UNIVERSAL_TENANT_ID,
                'data->name' => 'Nodifi Testing Tenant',
            ]);

            TenantDatabaseState::$tenant->domains()->delete();
            TenantDatabaseState::$tenant->domains()->firstOrCreate([
                'domain' => TenantDatabaseState::domain(),
            ]);
            TenantDatabaseState::$tenant->refresh();
        }

        return $this;
    }

    private function migrateTenantDatabase(): self
    {
        $this->artisan('tenants:migrate-fresh', [
            '--tenants' => [TenantDatabaseState::$tenant->id],
        ]);

        return $this;
    }

    private function runTenantSeeders(): self
    {
        foreach ([
            DatabaseSeeder::class,
            TestingSeeder::class,
        ] as $seeder) {
            $this->artisan('tenants:seed', [
                '--tenants' => [TenantDatabaseState::$tenant->id],
                '--class' => $seeder,
            ]);
        }

        return $this;
    }

    private function initialiseTenant(): self
    {
        tenancy()->initialize(TenantDatabaseState::$tenant);

        User::query()->update([
            'default_group_id' => Group::firstWhere('slug', 'testing-group')->id,
        ]);

        return $this;
    }
}
