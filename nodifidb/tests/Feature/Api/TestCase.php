<?php

namespace Tests\Feature\Api;

use Tests\TestCase as BaseTestCase;
use Illuminate\Support\Facades\URL;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Database\Eloquent\Factory as EloquentFactory;
use Faker\Generator as FakerGenerator;

use App\Http\Helpers\Console;

abstract class TestCase extends BaseTestCase
{
    /* THESE ARE USER CONFIGURABLE */

    protected $tenant = 'phpunit';
    /**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting;
    protected $namespace = 'api/v1';

    /* *************************** */

    protected $tenantDomain;

    private $headers = [
        'Accept' => 'application/vnd.api+json',
        'Content-Type' => 'application/vnd.api+json'
    ];

    public function setUp(): void
    {
        parent::setUp();

        $this->tenantDomain = "{$this->tenant}.nodifidb.test";

        try {
            $tenant = tenancy()->findByDomain($this->tenantDomain);
        } catch(\Exception $ex) {
            $tenant = tenancy()->create($this->tenantDomain);
            $this->refresh($tenant);
        }

        tenancy()->initialize($tenant);

        // required to set tenant domain else will set it to app url
        URL::forceRootUrl("http://{$this->tenantDomain}");
    }

    private function refresh($tenant) {
        $this->artisan('tenants:migrate-fresh', ['--tenants' => $tenant['id']]);
        $this->artisan('tenants:seed', ['--class' => 'LocalUserSeeder', '--tenants' => $tenant['id']]);
    }

    /**
        * ! test to be run by resources
        * ! Developer must define this and write its test process
        * @param res resource class found in config('models.tenants')
    */
    abstract function _tests($res);

     // FAM
    public function testAddresses()   { $this->_tests('addresses');   }
    // public function testApproles()    { $this->_tests('approles');    }
    // public function testAssets()      { $this->_tests('assets');      }
    // public function testBoxes()       { $this->_tests('boxes');       }
    // public function testBusinesses()  { $this->_tests('businesses');  }
    // public function testExpenses()    { $this->_tests('expenses');    }
    // public function testGroups()      { $this->_tests('groups');      }
    // public function testIncomes()     { $this->_tests('incomes');     }
    // public function testLiabilities() { $this->_tests('liabilities'); }
    // public function testLoans()       { $this->_tests('loans');       }
    // public function testLocations()   { $this->_tests('locations');   }
    // public function testOccupancies() { $this->_tests('occupancies'); }
    // public function testPeople()      { $this->_tests('people');      }
    // public function testPurchases()   { $this->_tests('purchases');   }
    // public function testReferences()  { $this->_tests('references');  }
    // public function testRoles()       { $this->_tests('roles');       }
    // public function testKinds()       { $this->_tests('kinds');       }
    // public function testUsers()       { $this->_tests('users');       }
    // public function testValidations() { $this->_tests('validations'); }
    // public function testVisas()       { $this->_tests('visas');       }

    // FLEX
    // public function testFlows()         { $this->_tests('flows');         }
    // public function testLayouts()       { $this->_tests('layouts');       }
    // public function testComponents()    { $this->_tests('components');    }
    // public function testSpaces()        { $this->_tests('spaces');        }
    // public function testSubscriptions() { $this->_tests('subscriptions'); }
    // public function testSteps()         { $this->_tests('steps');         }
    // public function testFlowStatuses()  { $this->_tests('flow-statuses'); }
    // public function testStepStatuses()  { $this->_tests('step-statuses'); }
    // public function testBlocks()        { $this->_tests('blocks');        }
    // public function testSettings()      { $this->_tests('settings');      }

    public function testFinished()
    {
        switch($this->databaseSetting)
        {
            case 'retain':
                $message = "\n\n{$this->tenantDomain} data retained.";
            break;

            case 'delete':
                config([
                    'tenancy.queue_database_deletion' => false,
                    'tenancy.delete_database_after_tenant_deletion' => true,
                ]);

                tenancy()->findByDomain($this->tenantDomain)->delete();

                $message = "\n\n{$this->tenantDomain} deleted.";
            break;

            default:
                $tenant = tenancy()->findByDomain($this->tenantDomain);
                $this->refresh($tenant);

                $message = "\n\n{$this->tenantDomain} data refreshed.";
            break;
        }

        Console::info($message);
        $this->assertTrue(true);
    }

    protected function getRequest(String $resource, String $parameters, String $namespace = null)
    {
        $namespace = is_null($namespace) ? $this->namespace : $namespace;
        $api = "$namespace/$resource?$parameters";

        Console::info("Resource: $resource");
        Console::info("URL: " . url()->current() . '/' . $api);

        $response = $this->getJson($api, $this->headers);

        // required to reset tenant domain else it will just append $api to previous url
        $this->refreshApplication();
        URL::forceRootUrl("http://{$this->tenantDomain}");
        // -------------------------------------------

        return $response;
    }
}
