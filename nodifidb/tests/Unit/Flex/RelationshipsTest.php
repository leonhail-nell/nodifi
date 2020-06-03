<?php

namespace Tests\Unit\Flex;

use Tests\TestCase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\SQLiteConnection;
use Illuminate\Support\Facades\DB;

use App\Models\Flex\Flow;
use App\Models\Flex\Step;
use App\Models\Flex\Layout;
use App\Models\Flex\Block;
use App\Models\Flex\Space;
use App\Models\Flex\Component;
use App\Models\Flex\Subscription;

class RelationshipsTest extends TestCase
{
    use RefreshDatabase;

    private $flows;
    private $steps;
    private $layouts;
    private $blocks;
    private $spaces;
    private $components;
    private $subscriptions;

    public function setUp() {
        parent::setup();

        // https://tinyurl.com/y99bcvss
        // https://laracasts.com/discuss/channels/laravel/l51-how-to-change-factories-path-when-using-model-factories
        $this->app->singleton(Factory::class, function () {
            return Factory::construct('../database/factories/flex');
        });

        $this->flows         = factory(Flow::class, 2)->create();
        $this->steps         = factory(Step::class, 6)->create();
        $this->layouts       = factory(Layout::class, 2)->create();
        $this->blocks        = factory(Block::class, 7)->create();
        $this->spaces        = factory(Space::class, 2)->create();
        $this->components    = factory(Component::class, 2)->create();
        $this->subscriptions = factory(Subscription::class, 2)->create();
    }

    public function testFlowSteps() {
        $this->flows[0]->steps()->save($this->steps[0]);
        $this->steps[1]->flow()->associate($this->flows[1]);

        $step = $this->flows[0]->steps()->get()->where('name', $this->steps[0]->name);
        $flow = $this->steps[1]->flow()->get()->where('slug', $this->flows[1]->slug);

        $assertion = $flow->isNotEmpty() && $step->isNotEmpty();

        echo "Flow-Steps: Passed ($assertion)\n\n";
        $this->assertTrue($assertion);
    }

    public function testLayoutSteps() {
        $this->layouts[0]->steps()->save($this->steps[2]);
        $this->steps[3]->layout()->associate($this->layouts[1]);

        $step = $this->layouts[0]->steps()->get()->where('name', $this->steps[2]->name);
        $layout = $this->steps[3]->layout()->get()->where('name', $this->layouts[1]->name);

        $assertion = $layout->isNotEmpty() && $step->isNotEmpty();

        echo "Layout-Steps: Passed ($assertion)\n\n";
        $this->assertTrue($assertion);
    }

    public function testStepBlocks() {
        $this->steps[4]->blocks()->save($this->blocks[0]);
        $this->blocks[1]->step()->associate($this->steps[5]);

        $block = $this->steps[4]->blocks()->get()->where('id', $this->blocks[0]->id);
        $step = $this->blocks[1]->step()->get()->where('name', $this->steps[5]->name);

        $assertion = $step->isNotEmpty() && $block->isNotEmpty();

        echo "Step-Blocks: Passed ($assertion)\n\n";
        $this->assertTrue($assertion);
    }

    public function testSpaceBlocks() {
        $this->spaces[0]->blocks()->save($this->blocks[2]);
        $this->blocks[3]->space()->associate($this->spaces[1]);

        $block = $this->spaces[0]->blocks()->get()->where('id', $this->blocks[2]->id);
        $space = $this->blocks[3]->space()->get()->where('name', $this->spaces[1]->name);

        $assertion = $space->isNotEmpty() && $block->isNotEmpty();

        echo "Space-Blocks: Passed ($assertion)\n\n";
        $this->assertTrue($assertion);
    }

    public function testComponentBlocks() {
        $this->components[0]->blocks()->save($this->blocks[4]);
        $this->blocks[5]->component()->associate($this->components[1]);

        $block = $this->components[0]->blocks()->get()->where('id', $this->blocks[4]->id);
        $component = $this->blocks[5]->component()->get()->where('name', $this->components[1]->name);

        $assertion = $component->isNotEmpty() && $block->isNotEmpty();

        echo "Component-Blocks: Passed ($assertion)\n\n";
        $this->assertTrue($assertion);
    }

    public function testLayoutSpace() {
        $this->spaces[0]->layouts()->save($this->layouts[0]);
        $this->layouts[1]->spaces()->save($this->spaces[1]);

        $layout = $this->spaces[0]->layouts()->get()->where('name', $this->layouts[0]->name);
        $space = $this->layouts[1]->spaces()->get()->where('name', $this->spaces[1]->name);

        $assertion = $space->isNotEmpty() && $layout->isNotEmpty();

        echo "Layout-Space: Passed ($assertion)\n\n";
        $this->assertTrue($assertion);
    }

    public function testBlockSubscription() {
        $this->blocks[0]->subscriptions()->save($this->subscriptions[0]);
        $this->subscriptions[1]->blocks()->save($this->blocks[1]);

        $subscription = $this->blocks[0]->subscriptions()->get()->where('name', $this->subscriptions[0]->name);
        $block = $this->subscriptions[1]->blocks()->get()->where('id', $this->blocks[1]->id);

        $assertion = $block->isNotEmpty() && $subscription->isNotEmpty();

        echo "Block-Subscription: Passed ($assertion)\n\n";
        $this->assertTrue($assertion);
    }
}
