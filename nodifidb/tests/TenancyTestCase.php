<?php

namespace Tests;

use Tests\TestCase as BaseTestCase;
use App\Http\Helpers\Console;
use Illuminate\Support\Facades\DB;

abstract class TenancyTestCase extends BaseTestCase
{
    protected $tenant;
    protected $domain;
    protected $subDomain = 'phpunit';
    // May Add other seeder classes here for tenant
    protected $seeders = [];

    /**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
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

        $this->domain = "{$this->subDomain}.nodifidb.test";

        try {
            $tenant = tenancy()->findByDomain($this->domain);
        } catch(\Exception $ex) {
            $tenant = tenancy()->create($this->domain);
        }

        tenancy()->initialize($tenant);

        $this->tenant = $tenant;
    }

    /**
     * ! MUST BE DECLARED ***BEFORE*** All tests
     */
    abstract function testStart();

    /**
     * ! MUST BE RUN BY ABSTRACT FUNCTION testStart()
     */
    protected function start()
    {
        $this->refresh($this->tenant);

        $this->setMaxConnections(self::MAX_CONNECTIONS);
        $this->init();

        Console::info("************ Tenant ({$this->domain}) Started ************************");

        $this->assertTrue(true);
    }

    // Run any one time initializations here
    protected function init() {}

    /**
     * ! MUST BE DECLARED ***AFTER*** All tests
     */
    abstract function testEnd();

    /**
     * ! MUST BE RUN BY ABSTRACT FUNCTION testFinished()
     */
    protected function end()
    {
        switch($this->databaseSetting)
        {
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
                $this->clearData();

                $message = "{$this->domain} data removed.";
            break;
        }

        $this->setMaxConnections(self::DEFAULT_MAX_CONNECTIONS);

        Console::info("\n\n************ TESTS DONE: $message ************************");
        $this->assertTrue(true);
    }

    private function clearData() {
        $this->artisan('tenants:migrate-fresh', ['--tenants' => $this->tenant['id']]);
    }

    private function refresh() {
        $this->clearData();
        $this->artisan('tenants:seed', ['--class' => 'LocalUserSeeder', '--tenants' => $this->tenant['id']]);

        foreach($this->seeders as $seeder) {
            $this->artisan('tenants:seed', ['--class' => $seeder, '--tenants' => $this->tenant['id']]);
        }
    }

    private function setMaxConnections($max_connections)
    {
        if (!$this->persistentConnection) return;

        DB::statement(DB::raw("set global max_connections = $max_connections"));
    }
}
