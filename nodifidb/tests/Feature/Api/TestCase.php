<?php

namespace Tests\Feature\Api;

use Illuminate\Support\Facades\URL;
use Tests\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Database\Eloquent\Factory as EloquentFactory;
use Faker\Generator as FakerGenerator;

use App\Http\Helpers\Console;

abstract class TestCase extends BaseTestCase
{
    /* THESE ARE USER CONFIGURABLE */

    protected $tenant = 'phpunit';
    // set to true in child class if you want to keep test data. Faster runtime.
    protected $keepTestData = false;
    protected $namespace = 'api/v1';

    /* *************************** */

    private $headers = [
        'Accept' => 'application/vnd.api+json',
        'Content-Type' => 'application/vnd.api+json'
    ];

    public function setUp(): void
    {
        parent::setUp();

        $tenantDomain = "{$this->tenant}.nodifidb.test";

        try {
            $tenant = tenancy()->findByDomain($tenantDomain);
        } catch(\Exception $ex) {
            $tenant = tenancy()->create($tenantDomain);
            $this->artisan('tenants:migrate-fresh', ['--tenants' => $tenant['id']]);
        }

        tenancy()->initialize($tenant);
        // Console::info("$tenantDomain initialized.");

        URL::forceRootUrl("http://$tenantDomain");

        // https://tinyurl.com/y99bcvss
        // https://laracasts.com/discuss/channels/laravel/l51-how-to-change-factories-path-when-using-model-factories
        // $this->app->singleton(EloquentFactory::class, function ($app) {
        //     return EloquentFactory::construct($app->make(FakerGenerator::class), 'database/factories/flex');
        // });
    }

     /**
        * ! test to be run by resources
        * ! Developer must define this and write its test process
        * @param res resource class found in config('models.tenants')
    */
    abstract function _test($res);

     // FAM
    public function testAddresses()   { $this->_test('addresses');   }
    public function testApproles()    { $this->_test('approles');    }
    public function testAssets()      { $this->_test('assets');      }
    public function testBoxes()       { $this->_test('boxes');       }
    public function testBusinesses()  { $this->_test('businesses');  }
    public function testExpenses()    { $this->_test('expenses');    }
    public function testGroups()      { $this->_test('groups');      }
    public function testIncomes()     { $this->_test('incomes');     }
    public function testLiabilities() { $this->_test('liabilities'); }
    public function testLoans()       { $this->_test('loans');       }
    public function testLocations()   { $this->_test('locations');   }
    public function testOccupancies() { $this->_test('occupancies'); }
    public function testPeople()      { $this->_test('people');      }
    public function testPurchases()   { $this->_test('purchases');   }
    public function testReferences()  { $this->_test('references');  }
    public function testRoles()       { $this->_test('roles');       }
    public function testKinds()       { $this->_test('kinds');       }
    public function testUsers()       { $this->_test('users');       }
    public function testValidations() { $this->_test('validations'); }
    public function testVisas()       { $this->_test('visas');       }

    // FLEX
    public function testFlows()         { $this->_test('flex.flows');         }
    public function testLayouts()       { $this->_test('flex.layouts');       }
    public function testComponents()    { $this->_test('flex.components');    }
    public function testSpaces()        { $this->_test('flex.spaces');        }
    public function testSubscriptions() { $this->_test('flex.subscriptions'); }
    public function testSteps()         { $this->_test('flex.steps');         }
    public function testFlowStatuses()  { $this->_test('flex.flow-statuses'); }
    public function testStepStatuses()  { $this->_test('flex.step-statuses'); }
    public function testBlocks()        { $this->_test('flex.blocks');        }
    public function testSettings()      { $this->_test('flex.settings');      }

    public function testFinished()
    {
        if ($this->keepTestData) return;

        config([
            'tenancy.queue_database_deletion' => false,
            'tenancy.delete_database_after_tenant_deletion' => true,
        ]);
        $tenantDomain = "{$this->tenant}.nodifidb.test";
        tenancy()->findByDomain($tenantDomain)->delete();

        Console::info("\n\n$tenantDomain deleted.");

        $this->assertTrue(true);
    }

    /**
     * @param resource String e.g. 'flows'
     * @param args Array e.g. ['field1' => array('val1', 'val2'), 'field2' => array('val1', 'val2'), ...]
     * @param namespace String (opt) e.g. 'api/v1'
     *
     * returns response
     */
    protected function filter($resource, $params, $namespace = null)
    {
        $namespace = is_null($namespace) ? $this->namespace : $namespace;

        $parameters = [];
        foreach ($params as $field => $values)
        {
            $values = array_map(function($value) {
                return urlencode($value);
            }, $values);

            $values = implode(',', $values);
            $parameters[] = "filter[$field]=$values";
        }
        $parameters = implode('&', $parameters);
        $api = "$namespace/$resource?$parameters";

        Console::info("Resource: $resource");
        Console::info("URL: " . url()->current() . '/' . $api);

        return $this->getJson($api, $this->headers);
    }
}
