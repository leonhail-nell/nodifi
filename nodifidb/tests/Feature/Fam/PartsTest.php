<?php

namespace Tests\Feature\Fam;

use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use Tests\TenancyTestCase;

class PartsTest extends TenancyTestCase
{
    // See other Variables in Parent Class

    /**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database.
     */
    protected $databaseSetting = null;
    // Sometimes there's an issue where there are too many db connections,
    // Set this to true if you encouter it.
    protected $persistentConnection = false;
    // Add other seeders to be run on tenant here
    protected $seeders = [];
    protected $debug = false;

    // This runs every for testFunction
    public function setUp(): void
    {
        parent::setUp();
    }

    // Add any one time initializations here
    protected function init()
    {
    }

    public function testStart()
    {
        $this->start();
    }

    // ****** Add your testFunctions here ******************************

    public function testRelation()
    {
        $this->loans();
        $this->businesses();
        $this->people();
        $this->references();
    }

    // ************************************************************

    public function testEnd()
    {
        $this->end();
    }

    private function loans()
    {
        $this->generalTest('loans', false, true);
    }

    private function businesses()
    {
        $this->generalTest('businesses', true, true);
    }

    private function people()
    {
        $this->generalTest('people', true, false);
    }

    private function references()
    {
        $this->generalTest('references', true, false);
    }

    private function generalTest($resource, $parent = false, $child = false)
    {
        // TEST FROM LOAN/BUSINESS/PERSON/REFERENCE -------------------------------------------------------
        $record = factory(Resources::getClass($resource))->create();

        $parts = ['parent' => [], 'child' => []];
        $assertion = false;

        $functions = '';
        if ($parent) {
            $parts['parent'] = $record->parentParts()->first();
            $functions .= 'parentParts()';
        }

        if ($child) {
            $parts['child'] = $record->childParts()->first();
            $functions .= 'childParts()';
        }

        $assertion = isset($parts['parent']) && isset($parts['child']);
        Console::assertion("$resource $functions working", $assertion, $this->debug);
        Console::dump($parts, $this->debug);

        $this->assertTrue($assertion);

        // TEST FROM PARTS -------------------------------------------------------------
        /**
         * * NOTE: Since we're getting the part from the record itself, we expect the part to be of the same type as the record.
         */
        $class = Resources::getClass($resource);

        $child_assertion = true;
        if ($child) {
            $parts['child'] = $parts['child']->parent;
            $child_assertion = get_class($parts['child']) == $class;
        }

        $parent_assertion = true;
        if ($parent) {
            $parts['parent'] = $parts['parent']->child;
            $parent_assertion = get_class($parts['parent']) == $class;
        }

        $assertion = $child_assertion && $parent_assertion;
        Console::assertion('Part child()/parent()', $assertion, $this->debug);
        Console::dump($parts, $this->debug);

        $this->assertTrue($assertion);
    }
}
