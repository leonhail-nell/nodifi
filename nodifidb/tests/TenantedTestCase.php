<?php

namespace Tests;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Stancl\Tenancy\Exceptions\TenantDatabaseAlreadyExistsException;
use Stancl\Tenancy\Exceptions\TenantDoesNotExistException;
use Stancl\Tenancy\Tenant;
use TestingSeeder;
use Tests\Concerns\AuthenticatesApiUsers;

abstract class TenantedTestCase extends TestCase
{
    use AuthenticatesApiUsers;
    use DatabaseMigrations;

    /** @var class-string[] */
    protected array $seeders = [];

    public function createTenant(array $data = [], string $domain = 'nodifi.testing.localhost'): Tenant
    {
        try {
            $tenant = Tenant::create($domain, $data);
        } catch (TenantDatabaseAlreadyExistsException $e) {
            // The test database already exists, so just create the central record
            Config::set([
                'tenancy.create_database' => false,
            ]);

            $tenant = Tenant::create($domain, $data);
        }

        return $tenant;
    }

    protected function setUp(): void
    {
        parent::setUp();

        Config::set([
            'tenancy.database.prefix' => 'test_dat_',
        ]);

        // Initialising a universal tenant allows us to always have the same
        // tenant database created in testing to cover most testint cases.
        $this->tenant = $this->initUniversalTenant();
    }

    protected function tearDown(): void
    {
        $this->cleanupTenants();

        parent::tearDown();
    }

    protected function initUniversalTenant(): Tenant
    {
        try {
            $tenant = tenancy()->findById(TenantDatabaseState::UNIVERSAL_TENANT_ID);
        } catch (TenantDoesNotExistException $e) {
            $tenant = $this->createTenant([
                'id' => TenantDatabaseState::UNIVERSAL_TENANT_ID,
            ]);
        }

        tenancy()->initialize($tenant);

        $this->prepareDomain($tenant);

        if (! TenantDatabaseState::$initialised) {
            $this->prepareTenantDatabase($tenant);

            TenantDatabaseState::$initialised = true;
        }

        $this->beginDatabaseTransaction($tenant);

        return $tenant;
    }

    protected function prepareDomain(Tenant $tenant): void
    {
        $domain = Arr::first($tenant->domains);

        App::make('url')->forceRootUrl("http://{$domain}");
    }

    protected function prepareTenantDatabase(Tenant $tenant): void
    {
        $this->artisan('tenants:migrate', [
            '--tenants' => [$tenant->id],
        ]);

        $this->artisan('tenants:seed', [
            '--tenants' => [$tenant->id],
            '--class' => 'DatabaseSeeder',
        ]);
    }

    protected function beginDatabaseTransaction(Tenant $tenant): void
    {
        /** @var \Illuminate\Database\DatabaseManager $db */
        $database = $this->app->make('db');

        $database->connection($tenant->getConnectionName())->beginTransaction();

        $this->runSeeders();

        $this->beforeApplicationDestroyed(function () use ($database, $tenant) {
            $database->connection($tenant->getConnectionName())->rollBack();

            tenancy()->end();
        });
    }

    /** @return class-string[] */
    protected function seeders(): array
    {
        return array_unique(array_merge([TestingSeeder::class], $this->seeders));
    }

    protected function runSeeders(): void
    {
        foreach ($this->seeders() as $seeder) {
            $this->seed($seeder);
        }
    }

    protected function cleanupTenants(): void
    {
        Config::set([
            'tenancy.delete_database_after_tenant_deletion' => true,
            'tenancy.queue_database_deletion' => false,
        ]);

        tenancy()->all()->each(function (Tenant $tenant) {
            if ($tenant->id === TenantDatabaseState::UNIVERSAL_TENANT_ID) {
                return;
            }

            $tenant->delete();
        });
    }
}
