<?php

namespace Tests\Unit\Flex;

use Tests\TestCase;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Illuminate\Database\Eloquent\Factory as EloquentFactory;
use Faker\Generator as FakerGenerator;

use App\Models\Flex\Flow;
use App\Models\Flex\Step;
use App\Models\Flex\Layout;
use App\Models\Flex\Block;
use App\Models\Flex\Space;
use App\Models\Flex\Component;
use App\Models\Flex\Subscription;

use App\Helpers\Console;

class RelationshipsTest extends TestCase
{
    use RefreshDatabase;

    private static $flows;
    private static $steps;
    private static $layouts;
    private static $blocks;
    private static $spaces;
    private static $components;
    private static $subscriptions;

    public function setUp(): void 
    {
        parent::setUp();
        
        $this->artisan('migrate', ['--path' => 'database/migrations/tenant']);

        // // https://tinyurl.com/y99bcvss
        // // https://laracasts.com/discuss/channels/laravel/l51-how-to-change-factories-path-when-using-model-factories
        $this->app->singleton(EloquentFactory::class, function ($app) {
            return EloquentFactory::construct($app->make(FakerGenerator::class), 'database/factories/flex');
        });

        self::$flows         = factory(Flow::class, 2)->create();
        self::$steps         = factory(Step::class, 6)->create();
        self::$layouts       = factory(Layout::class, 2)->create();
        self::$blocks        = factory(Block::class, 7)->create();
        self::$spaces        = factory(Space::class, 2)->create();
        self::$components    = factory(Component::class, 2)->create();
        self::$subscriptions = factory(Subscription::class, 2)->create();
    }

    public function testFlowSteps() {
        self::$flows[0]->steps()->save(self::$steps[0]);
        self::$steps[1]->flow()->associate(self::$flows[1]);

        $step = self::$flows[0]->steps()->get()->where('name', self::$steps[0]->name);
        $flow = self::$steps[1]->flow()->get()->where('slug', self::$flows[1]->slug);

        $assertion = $flow->isNotEmpty() && $step->isNotEmpty();

        Console::assertion("Flow-Steps", $assertion);
        
        $this->assertTrue($assertion);
    }

    public function testLayoutSteps() {
        self::$layouts[0]->steps()->save(self::$steps[2]);
        self::$steps[3]->layout()->associate(self::$layouts[1]);

        $step = self::$layouts[0]->steps()->get()->where('name', self::$steps[2]->name);
        $layout = self::$steps[3]->layout()->get()->where('name', self::$layouts[1]->name);

        $assertion = $layout->isNotEmpty() && $step->isNotEmpty();

        Console::assertion("Layout-Steps", $assertion);
        
        $this->assertTrue($assertion);
    }

    public function testStepBlocks() {
        self::$steps[4]->blocks()->save(self::$blocks[0]);
        self::$blocks[1]->step()->associate(self::$steps[5]);

        $block = self::$steps[4]->blocks()->get()->where('id', self::$blocks[0]->id);
        $step = self::$blocks[1]->step()->get()->where('name', self::$steps[5]->name);

        $assertion = $step->isNotEmpty() && $block->isNotEmpty();

        Console::assertion("Step-Blocks", $assertion);
        
        $this->assertTrue($assertion);
    }

    public function testSpaceBlocks() {
        self::$spaces[0]->blocks()->save(self::$blocks[2]);
        self::$blocks[3]->space()->associate(self::$spaces[1]);

        $block = self::$spaces[0]->blocks()->get()->where('id', self::$blocks[2]->id);
        $space = self::$blocks[3]->space()->get()->where('name', self::$spaces[1]->name);

        $assertion = $space->isNotEmpty() && $block->isNotEmpty();

        Console::assertion("Space-Blocks", $assertion);
        
        $this->assertTrue($assertion);
    }

    public function testComponentBlocks() {
        self::$components[0]->blocks()->save(self::$blocks[4]);
        self::$blocks[5]->component()->associate(self::$components[1]);

        $block = self::$components[0]->blocks()->get()->where('id', self::$blocks[4]->id);
        $component = self::$blocks[5]->component()->get()->where('name', self::$components[1]->name);

        $assertion = $component->isNotEmpty() && $block->isNotEmpty();

        Console::assertion("Component-Blocks", $assertion);
        
        $this->assertTrue($assertion);
    }

    public function testLayoutSpace() {
        self::$spaces[0]->layouts()->save(self::$layouts[0]);
        self::$layouts[1]->spaces()->save(self::$spaces[1]);

        $layout = self::$spaces[0]->layouts()->get()->where('name', self::$layouts[0]->name);
        $space = self::$layouts[1]->spaces()->get()->where('name', self::$spaces[1]->name);

        $assertion = $space->isNotEmpty() && $layout->isNotEmpty();

        Console::assertion("Layout-Spaces", $assertion);
        
        $this->assertTrue($assertion);
    }

    public function testBlockSubscription() {
        self::$blocks[0]->subscriptions()->save(self::$subscriptions[0]);
        self::$subscriptions[1]->blocks()->save(self::$blocks[1]);

        $subscription = self::$blocks[0]->subscriptions()->get()->where('name', self::$subscriptions[0]->name);
        $block = self::$subscriptions[1]->blocks()->get()->where('id', self::$blocks[1]->id);

        $assertion = $block->isNotEmpty() && $subscription->isNotEmpty();

        Console::assertion("Block-Subscription", $assertion);
        
        $this->assertTrue($assertion);
    }
}
