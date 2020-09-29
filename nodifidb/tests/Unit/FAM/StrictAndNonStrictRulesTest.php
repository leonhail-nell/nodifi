<?php

namespace Tests\Unit\FAM;

use Tests\TenancyTestCase;
use App\Http\Helpers\Console;

class StrictAndNonStrictRulesTest extends TenancyTestCase
{
    // See other Variables in Parent Class

	/**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = null;
    // Sometimes there's an issue where there are too many db connections,
    // Set this to true if you encouter it.
    protected $persistentConnection = false;
    // Add other seeders to be run on tenant here
    protected $seeders = [];

    // This runs every for testFunction
    public function setUp(): void {
        parent::setUp();
    }

    // Add any one time initializations here
    protected function init() {}

    public function testStart() {
        $this->start();
    }

    // ****** Add your testFunctions here ******************************

    public function testStrictRules() {
        $this->assertTrue(true);
    }

    public function testNonStrictRules() {
        $this->assertTrue(true);
    }

    // ************************************************************

    public function testEnd() {
        $this->end();
    }
}