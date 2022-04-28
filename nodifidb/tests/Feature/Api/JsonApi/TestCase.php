<?php

namespace Tests\Feature\Api\JsonApi;

use Illuminate\Support\Facades\DB;

abstract class TestCase extends ApiTestCase
{
    protected $tenantDomain;

    // This runs every for testFunction
    public function setUp(): void
    {
        parent::setUp();

        $this->tenantDomain = $this->domain;
    }

    // Add any one time initializations here
    protected function init()
    {
        // note: we shouldn't check for strict rules for json api tests
        DB::table('validation_rules')->where('strict', 1)->update([
            'strict' => 0,
        ]);
    }

    /**
     * ! test to be run by resources
     * ! Developer must define this and write its test process.
     * @param res resource class found in config('models.tenants')
     */
    abstract public function _tests($res);

    public function testStart()
    {
        $this->start();
    }

    // ****** Add your testFunctions here ******************************

    // FLEX
    public function testFlows()
    {
        $this->_tests('flows');
    }

    public function testLayouts()
    {
        $this->_tests('layouts');
    }

    public function testComponents()
    {
        $this->_tests('components');
    }

    public function testSpaces()
    {
        $this->_tests('spaces');
    }

    public function testSubscriptions()
    {
        $this->_tests('subscriptions');
    }

    public function testSteps()
    {
        $this->_tests('steps');
    }

    public function testFlowStatuses()
    {
        $this->_tests('flow-statuses');
    }

    public function testStepStatuses()
    {
        $this->_tests('step-statuses');
    }

    public function testBlocks()
    {
        $this->_tests('blocks');
    }

    public function testSettings()
    {
        $this->_tests('settings');
    }

    // ************************************************************

    public function testEnd()
    {
        $this->end();
    }
}
