<?php

namespace Tests;

use App\Http\Helpers\Boxapi\BoxAppUser;
use App\Http\Helpers\Boxapi\FakeBoxAppUser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Stancl\Tenancy\Exceptions\TenantDatabaseAlreadyExistsException;
use Stancl\Tenancy\Exceptions\TenantDoesNotExistException;
use Stancl\Tenancy\StorageDrivers\Database\TenantRepository;
use Stancl\Tenancy\Tenant;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\CleansUpTenants;
use Tests\Concerns\HasPayloads;

abstract class TenantedTestCase extends TestCase
{
    use AuthenticatesApiUsers;
    use CleansUpTenants;
    use HasPayloads;
    use RefreshDatabase;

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
            'tenancy.database.prefix' => config('tenancy.database.prefix') ?: 'test_dat_',
        ]);

        App::bind(BoxAppUser::class, FakeBoxAppUser::class);

        $this->beforeInitialisingUniversalTenant();

        // Initialising a universal tenant allows us to always have the same
        // tenant database created in testing to cover most testint cases.
        $this->initUniversalTenant();

        $this->afterInitialisingUniversalTenant();

        // Don't use the ThrottleRequests middleware, as we will otherwise hit limits. Repeatedly.
        $this->withoutMiddleware([
            ThrottleRequests::class,
        ]);
    }

    protected function tearDown(): void
    {
        $this->cleanupTenants();

        parent::tearDown();
    }

    protected function initUniversalTenant(): Tenant
    {
        $tenants = app(TenantRepository::class);

        if (! isset(TenantDatabaseState::$tenant) ||
            // Handle scenarios where an errant RefreshDatabase trait can recreate the central database
            $tenants->where('id', TenantDatabaseState::UNIVERSAL_TENANT_ID)->doesntExist()
        ) {
            try {
                TenantDatabaseState::$tenant = tenancy()->findById(TenantDatabaseState::UNIVERSAL_TENANT_ID);
            } catch (TenantDoesNotExistException $e) {
                TenantDatabaseState::$tenant = $this->createTenant([
                    'id' => TenantDatabaseState::UNIVERSAL_TENANT_ID,
                    'name' => 'Nodifi Testing Tenant',
                ]);
            }
        }

        tenancy()->initialize(TenantDatabaseState::$tenant);

        $this->prepareDomain();

        if (! TenantDatabaseState::$initialised) {
            $this->prepareTenantDatabase();

            TenantDatabaseState::$initialised = true;
        }

        $this->beginTenantDatabaseTransaction();

        return TenantDatabaseState::$tenant;
    }

    protected function prepareDomain(): void
    {
        $domain = Arr::first(TenantDatabaseState::$tenant->domains);

        App::make('url')->forceRootUrl("http://{$domain}");
    }

    public function prepareTenantDatabase(?Tenant $tenant = null): void
    {
        if (! TenantDatabaseState::shouldMigrate()) {
            return;
        }

        $this->artisan('tenants:migrate', [
            '--tenants' => [$tenant->id ?? TenantDatabaseState::$tenant->id],
        ]);

        foreach ([
            'DatabaseSeeder',
            'TestingSeeder',
        ] as $seeder) {
            $this->artisan('tenants:seed', [
                '--tenants' => [$tenant->id ?? TenantDatabaseState::$tenant->id],
                '--class' => $seeder,
            ]);
        }
    }

    protected function beginTenantDatabaseTransaction(): void
    {
        /** @var \Illuminate\Database\Connection $connection */
        $connection = $this->app['db']->connection(TenantDatabaseState::$tenant->getConnectionName());

        $dispatcher = $connection->getEventDispatcher();

        $connection->unsetEventDispatcher();
        $connection->beginTransaction();
        $connection->setEventDispatcher($dispatcher);

        $this->runSeeders();

        $this->beforeApplicationDestroyed(function () use ($connection) {
            $dispatcher = $connection->getEventDispatcher();

            $connection->unsetEventDispatcher();
            $connection->rollBack();
            $connection->setEventDispatcher($dispatcher);
            $connection->disconnect();

            tenancy()->end();
        });
    }

    /** @return class-string[] */
    protected function seeders(): array
    {
        return array_unique($this->seeders);
    }

    protected function runSeeders(): void
    {
        foreach ($this->seeders() as $seeder) {
            $this->seed($seeder);
        }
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
}
