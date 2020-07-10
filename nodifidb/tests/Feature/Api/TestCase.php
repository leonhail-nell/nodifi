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

    /*
        !! MUST
        ! Be declared as last test function
        ! run cleanUp function
    */
    abstract function testFinished();
    protected function cleanUp(): void
    {
        if ($this->keepTestData) return;

        config([
            'tenancy.queue_database_deletion' => false,
            'tenancy.delete_database_after_tenant_deletion' => true,
        ]);
        $tenantDomain = "{$this->tenant}.nodifidb.test";
        tenancy()->findByDomain($tenantDomain)->delete();

        Console::info("\n\n$tenantDomain deleted.");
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
