<?php

namespace Tests;

use App\Http\Helpers\Console;
use App\Traits\TestLogging;
use Illuminate\Support\Facades\DB;
use Tests\TestCase as BaseTestCase;

/**
 * ! If any changes are made to this class. PLEASE MAKE SURE it won't conflict with its child classes.
 * ALSO MAKE SURE that the make-tenancy-test.stub is updated if necessary.
 */
abstract class TenancyTestCase extends BaseTestCase
{
    use TestLogging;

    protected $tenant;
    protected $domain;
    protected $subDomain = 'phpunit';
    // May Add other seeder classes here for tenant
    protected $seeders = [];

    /**
     * @param string $databaseSetting This runs AFTER all the TESTS
     * null - removes all data
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting;
    // Sometimes there's an issue where there are too many db connections,
    // Set to true if you encouter it.
    protected $persistentConnection = false;

    // MYSQL's default max connections is 151
    const DEFAULT_MAX_CONNECTIONS = 151;
    const MAX_CONNECTIONS = 1000;

    // This runs every for testFunction
    public function setUp(): void
    {
        parent::setUp();

        $this->markTestSkipped('Needs to be migrated to modern testing structure.');

        $this->domain = "{$this->subDomain}.".config('tenancy.central_domain');

        try {
            $tenant = tenancy()->findByDomain($this->domain);
        } catch (\Exception $ex) {
            $tenant = tenancy()->create($this->domain);
        }

        tenancy()->initialize($tenant);

        $this->tenant = $tenant;
    }

    /**
     * ! MUST BE DECLARED ***BEFORE*** All tests.
     */
    abstract public function testStart();

    /**
     * ! MUST BE RUN BY ABSTRACT FUNCTION testStart().
     */
    protected function start()
    {
        // Re-migrates database and re-runs all seeders
        $this->refreshTenant($this->tenant['id']);
        $this->setMaxConnections(self::MAX_CONNECTIONS);
        $this->init();

        Console::info("************ Tenant ({$this->domain}) Started ************************");

        $this->assertTrue(true);
    }

    // Run any one time initializations here
    protected function init()
    {
    }

    /**
     * ! MUST BE DECLARED ***AFTER*** All tests.
     */
    abstract public function testEnd();

    /**
     * ! MUST BE RUN BY ABSTRACT FUNCTION testEnd().
     */
    protected function end()
    {
        switch ($this->databaseSetting) {
            case 'retain':
                $message = "{$this->domain} data retained.";
            break;

            case 'delete':
                config([
                    'tenancy.queue_database_deletion' => false,
                    'tenancy.delete_database_after_tenant_deletion' => true,
                ]);

                tenancy()->findByDomain($this->domain)->delete();

                $message = "{$this->domain} deleted.";
            break;

            default:
                $this->clearData($this->tenant['id']);

                $message = "{$this->domain} data removed.";
            break;
        }

        $this->setMaxConnections(self::DEFAULT_MAX_CONNECTIONS);

        Console::info("\n\n************ TESTS DONE: $message ************************");
        $this->assertTrue(true);
    }

    private function clearData($tenantId)
    {
        $this->artisan('tenants:migrate-fresh', ['--tenants' => $tenantId]);
    }

    private function refreshTenant($tenantId)
    {
        $this->clearData($tenantId);

        $this->runSeeders($tenantId);
    }

    private function runSeeders($tenantId)
    {
        $this->artisan('tenants:seed', ['--tenants' => $tenantId]); // default DatabaseSeeder

        foreach ($this->seeders as $seeder) {
            $this->artisan('tenants:seed', ['--class' => $seeder, '--tenants' => $tenantId]);
        }
    }

    private function setMaxConnections($max_connections)
    {
        if (! $this->persistentConnection) {
            return;
        }

        DB::statement(DB::raw("set global max_connections = $max_connections"));
    }
}
