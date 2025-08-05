<?php

namespace Tests;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Tenant;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\Lenders\LenderGroupSeeder;
use Database\Seeders\Scenarios\SubmissionScenarioSeeder;
use Database\Seeders\Tests\TestingSeeder;
use Illuminate\Database\Connection;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\URL;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\CleansUpTenants;
use Tests\Concerns\CreatesTenants;
use Tests\Concerns\HasPayloads;
use Tests\Concerns\ManagesViteAssets;
use Tests\Concerns\MocksForrest;

abstract class TenantedTestCase extends TestCase
{
    use AuthenticatesApiUsers;
    use CleansUpTenants;
    use CreatesTenants;
    use DatabaseTransactions;
    use HasPayloads;
    use ManagesViteAssets;
    use MocksForrest;

    /** @var class-string[] */
    protected array $seeders = [];

    protected $connectionsToTransact = ['central'];

    protected function setUp(): void
    {
        parent::setUp();

        // Don't try to resolve frontend assets. They will not exist.
        $this->withoutTenantedVite();

        // Don't use the ThrottleRequests middleware, as we will otherwise hit limits. Repeatedly.
        $this->withoutMiddleware([
            ThrottleRequests::class,
        ]);

        // Don't send any SalesForce requests by default. Subsequent calls will override the default mock.
        $this->mockForrest(binding: 'forrest');
        $this->mockForrest(binding: 'forrest.levin');
        $this->mockForrest(binding: 'forrest.nodificrm');
        $this->mockForrest(binding: 'forrest.psp');

        $this->beforeInitialisingUniversalTenant();

        // Initialising a universal tenant allows us to always have the same
        // tenant database created in testing to cover most testint cases.
        $this->initUniversalTenant();

        $this->afterInitialisingUniversalTenant();

        // Don't create box folder when applications are created
        Queue::fake([
            CreateFoldersForApplication::class,
        ]);
    }

    protected function tearDown(): void
    {
        $this->cleanupTenants();

        parent::tearDown();
    }

    public function prepareTenantDatabase(?Tenant $tenant = null): void
    {
        if (! TenantDatabaseState::shouldMigrate($tenant)) {
            return;
        }

        $this->artisan('tenants:migrate-fresh', [
            '--tenants' => [$tenant->id ?? tenant()->id],
        ]);

        foreach ([
            DatabaseSeeder::class,
            TestingSeeder::class,
            LenderGroupSeeder::class,
        ] as $seeder) {
            $this->artisan('tenants:seed', [
                '--tenants' => [$tenant->id ?? tenant()->id],
                '--class' => $seeder,
            ]);
        }
    }

    protected function initUniversalTenant(): Tenant
    {
        if (! isset(TenantDatabaseState::$tenant) ||
            // Handle scenarios where an errant RefreshDatabase trait can recreate the central database
            Tenant::where('id', TenantDatabaseState::id())->doesntExist()
        ) {
            if (! TenantDatabaseState::$tenant = Tenant::find(TenantDatabaseState::id())) {
                TenantDatabaseState::$tenant = $this->createTenant([
                    'id' => TenantDatabaseState::id(),
                    'data->name' => 'Nodifi Testing Tenant',
                ]);
            }
        }

        tenancy()->initialize(TenantDatabaseState::$tenant);

        $this->prepareDomain();

        if (! TenantDatabaseState::$initialised) {
            $this->prepareTenantDatabase();

            TenantDatabaseState::$initialised = true;
        }

        $this->beginTenantDatabaseTransaction($this->app['db']->connection('tenant'));
        $this->beginTenantDatabaseTransaction($this->app['db']->connection('app'));

        $this->runSeeders();

        return TenantDatabaseState::$tenant;
    }

    protected function prepareDomain(): void
    {
        $domain = tenant()->domains->first()?->domain;

        App::make('url')->forceRootUrl("http://{$domain}");
    }

    protected function beginTenantDatabaseTransaction(Connection $connection): void
    {
        $dispatcher = $connection->getEventDispatcher();

        $connection->unsetEventDispatcher();
        $connection->beginTransaction();
        $connection->setEventDispatcher($dispatcher);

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
        // Migrate central database
        $this->artisan('migrate');
    }

    /**
     * Perform any actions after initialising the universal tenant.
     * These actions run in a transaction on the tenant database.
     */
    protected function afterInitialisingUniversalTenant(): void
    {
        // ...
    }

    protected function setTenantDomain(string $domain): void
    {
        tap(tenant(), function (Tenant $tenant) use ($domain) {
            $tenant->domains()->delete();

            $tenant->domains()->firstOrCreate([
                'domain' => $domain,
            ]);

            $tenant->refresh();
        });
    }

    /**
     * @param  class-string<\Database\Seeders\Tests\Lenders\SubmissionScenarioSeeder>  $seeder
     */
    protected function seedScenario(string $seeder, ?LenderSlug $target = null): Application
    {
        return tap(new $seeder(), function (SubmissionScenarioSeeder $seeder) use ($target) {
            $seeder->__invoke([$target]);
        })->application()->refresh();
    }

    protected function setupPlatformDomain(string $domain): void
    {
        URL::forceRootUrl("http://{$domain}");
        $this->setTenantDomain($domain);
    }
}
