<?php

namespace Tests\Unit\Flex;

use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use Tests\TenancyTestCase;

class RelationshipsTest extends TenancyTestCase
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

    // This runs every for testFunction
    public function setUp(): void
    {
        parent::setUp();
    }

    private static $flows;
    private static $steps;
    private static $layouts;
    private static $blocks;
    private static $spaces;
    private static $components;
    private static $subscriptions;

    // Add any one time initializations here
    protected function init()
    {
        self::$flows = factory(Resources::getClass('flows'), 2)->create();
        self::$steps = factory(Resources::getClass('steps'), 6)->create();
        self::$layouts = factory(Resources::getClass('layouts'), 2)->create();
        self::$blocks = factory(Resources::getClass('blocks'), 7)->create();
        self::$spaces = factory(Resources::getClass('spaces'), 2)->create();
        self::$components = factory(Resources::getClass('components'), 2)->create();
        self::$subscriptions = factory(Resources::getClass('subscriptions'), 2)->create();
    }

    public function testStart()
    {
        $this->start();
    }

    // ****** Add your testFunctions here ******************************

    public function testFlowSteps()
    {
        self::$flows[0]->steps()->save(self::$steps[0]);
        self::$steps[1]->flow()->associate(self::$flows[1]);

        $step = self::$flows[0]->steps()->get()->where('name', self::$steps[0]->name);
        $flow = self::$steps[1]->flow()->get()->where('slug', self::$flows[1]->slug);

        $assertion = $flow->isNotEmpty() && $step->isNotEmpty();

        Console::assertion('Flow-Steps', $assertion, false);

        $this->assertTrue($assertion);
    }

    public function testLayoutSteps()
    {
        self::$layouts[0]->steps()->save(self::$steps[2]);
        self::$steps[3]->layout()->associate(self::$layouts[1]);

        $step = self::$layouts[0]->steps()->get()->where('name', self::$steps[2]->name);
        $layout = self::$steps[3]->layout()->get()->where('name', self::$layouts[1]->name);

        $assertion = $layout->isNotEmpty() && $step->isNotEmpty();

        Console::assertion('Layout-Steps', $assertion, false);

        $this->assertTrue($assertion);
    }

    public function testStepBlocks()
    {
        self::$steps[4]->blocks()->save(self::$blocks[0]);
        self::$blocks[1]->step()->associate(self::$steps[5]);

        $block = self::$steps[4]->blocks()->get()->where('id', self::$blocks[0]->id);
        $step = self::$blocks[1]->step()->get()->where('name', self::$steps[5]->name);

        $assertion = $step->isNotEmpty() && $block->isNotEmpty();

        Console::assertion('Step-Blocks', $assertion, false);

        $this->assertTrue($assertion);
    }

    public function testSpaceBlocks()
    {
        self::$spaces[0]->blocks()->save(self::$blocks[2]);
        self::$blocks[3]->space()->associate(self::$spaces[1]);

        $block = self::$spaces[0]->blocks()->get()->where('id', self::$blocks[2]->id);
        $space = self::$blocks[3]->space()->get()->where('name', self::$spaces[1]->name);

        $assertion = $space->isNotEmpty() && $block->isNotEmpty();

        Console::assertion('Space-Blocks', $assertion, false);

        $this->assertTrue($assertion);
    }

    public function testComponentBlocks()
    {
        self::$components[0]->blocks()->save(self::$blocks[4]);
        self::$blocks[5]->component()->associate(self::$components[1]);

        $block = self::$components[0]->blocks()->get()->where('id', self::$blocks[4]->id);
        $component = self::$blocks[5]->component()->get()->where('name', self::$components[1]->name);

        $assertion = $component->isNotEmpty() && $block->isNotEmpty();

        Console::assertion('Component-Blocks', $assertion, false);

        $this->assertTrue($assertion);
    }

    public function testLayoutSpace()
    {
        self::$spaces[0]->layouts()->save(self::$layouts[0]);
        self::$layouts[1]->spaces()->save(self::$spaces[1]);

        $layout = self::$spaces[0]->layouts()->get()->where('name', self::$layouts[0]->name);
        $space = self::$layouts[1]->spaces()->get()->where('name', self::$spaces[1]->name);

        $assertion = $space->isNotEmpty() && $layout->isNotEmpty();

        Console::assertion('Layout-Spaces', $assertion, false);

        $this->assertTrue($assertion);
    }

    public function testBlockSubscription()
    {
        self::$blocks[0]->subscriptions()->save(self::$subscriptions[0]);
        self::$subscriptions[1]->blocks()->save(self::$blocks[1]);

        $subscription = self::$blocks[0]->subscriptions()->get()->where('name', self::$subscriptions[0]->name);
        $block = self::$subscriptions[1]->blocks()->get()->where('id', self::$blocks[1]->id);

        $assertion = $block->isNotEmpty() && $subscription->isNotEmpty();

        Console::assertion('Block-Subscription', $assertion, false);

        $this->assertTrue($assertion);
    }

    // ************************************************************

    public function testEnd()
    {
        $this->end();
    }
}
