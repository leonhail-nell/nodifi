<?php

namespace Database\Seeds\Flex\V1\Flows\Bits;

use Illuminate\Database\Seeder as BaseSeeder;

use App\Models\Flex\Flow;
use App\Models\Flex\Step;
use App\Models\Flex\Block;
use App\Models\Flex\Setting;

class Seeder extends BaseSeeder
{
    protected $container;

    protected function seedFlows()
    {
        $flows = $this->container->flows();

        foreach ($flows as $idx => $data) {
            $flow = Flow::firstOrNew($data);
            $flow->save();

            $this->container->store('flows', $idx, $flow);
        }
    }


    protected function seedSteps()
    {
        $steps = $this->container->steps();

        foreach ($steps as $idx => $data) {
            list($flow, $layout, $index, $name) = array_values($data);

            // checks if there is already an existing record, if there is, just update that one.
            $step = Step::firstOrNew([
                'flow_id' => $flow->id,
                'layout_id' => $layout->id,
                'index' => $index,
                'name' => $name
            ]);

            if ($flow) {
                $step->flow()->associate($flow);
            }

            if ($layout) {
                $step->layout()->associate($layout);
            }

            $step->save();

            $this->container->store('steps', $idx, $step);
        }
    }

    protected function seedBlocks()
    {
        $blocks = $this->container->blocks();

        foreach ($blocks as $idx => $data) {
            list($step, $component, $space, $order) = array_values($data);

            // checks if there is already an existing record, if there is, just update that one.
            $block = Block::firstOrNew([
                'step_id' => $step->id,
                'component_id' => $component->id,
                'space_id' => $space->id,
                'order' => $order
            ]);

            if ($step) {
                $block->step()->associate($step);
            }
            if ($component) {
                $block->component()->associate($component);
            }
            if ($space) {
                $block->space()->associate($space);
            }

            // save before associating
            $block->save();

            $this->container->store('blocks', $idx, $block);
        }
    }

    protected function seedBlockSubscription()
    {
        $this->container->store('block_subscription');
    }

    protected function seedSettings()
    {
        $settings = $this->container->settings();

        foreach ($settings as $data) {
            list($block, $name, $value, $context) = array_values($data);

            $setting = Setting::firstOrNew([
                'block_id' => $block->id,
                'name' => $name,
                'value' => $value,
                'context' => $context
            ]);

            $setting->block()->associate($block);
            $setting->save();
        }
    }
}
