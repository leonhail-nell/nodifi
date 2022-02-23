<?php

namespace Tests;

use App\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use Stancl\Tenancy\Exceptions\TenantDatabaseAlreadyExistsException;
use Stancl\Tenancy\Exceptions\TenantDoesNotExistException;
use Stancl\Tenancy\Tenant;
use TestingSeeder;
use Tests\Concerns\CleansUpTenants;

/**
 * @method \App\User getAdmin()
 * @method \App\User getAppManager()
 * @method \App\User getAppViewer()
 * @method \App\User getUserManager()
 * @method \App\User getGroupAppManager()
 * @method \App\User getGroupUserManager()
 * @method \App\User getUser()
 */
abstract class TenantedTestCase extends TestCase
{
    use CleansUpTenants;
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

    public function __call($name, $arguments)
    {
        // Look for method calls like getAdmin, getUserManager, etc., to provide
        // dynamic lookup and return of seeded test users of different types.
        if (Str::startsWith($name, 'get')) {
            $type = Str::after($name, 'get');

            return User::firstWhere('username', 'testing.'.Str::snake($type));
        }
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
}
