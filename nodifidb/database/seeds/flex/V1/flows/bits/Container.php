<?php

namespace Database\Seeds\Flex\V1\Flows\Bits;

use Database\Seeds\Flex\V1\Bits\BaseData as FlexData;

class Container
{
    protected $flows = [
        ['slug' => null, 'description' => null, 'controller'  => null],
    ];

    protected $steps = [
        ['flow_idx' => null, 'layout_idx' => null, 'index' => null, 'name' => null],
    ];

    protected $blocks = [
        ['step_idx' => null, 'component_idx' => null, 'space_idx' => null, 'order' => null],
    ];

    protected $block_subscription_mapping = [
        ['block_idx' => null, 'subscriptions' => [null]],
    ];

    protected $settings = [
        ['block_idx' => null, 'name' => null, 'value' => null, 'context' => null],
    ];

    public function flows()
    {
        return $this->flows;
    }

    public function steps()
    {
        $steps = $this->steps;
        $flows = $this->flows;

        foreach ($steps as $step) {
            list($flowIdx, $layoutIdx, $index, $name) = array_values($step);

            $flow = $flows[$flowIdx]['record'];
            $layout = FlexData::layout($layoutIdx);

            $output[] = [
                'flow' => $flow,
                'layout' => $layout,
                'index' => $index,
                'name' => $name
            ];
        }

        return $output;
    }

    public function blocks()
    {
        $blocks = $this->blocks;
        $steps = $this->steps;

        $output = [];
        foreach ($blocks as $block) {
            $step = $steps[$block['step_idx']]['record'];
            $component = FlexData::component($block['component_idx']);
            $space = FlexData::space($block['space_idx']);

            $output[] = [
                'step' => $step,
                'component' => $component,
                'space' => $space,
                'order' => $block['order'],
            ];
        }

        return $output;
    }

    public function settings()
    {
        $settings = $this->settings;
        $blocks = $this->blocks;

        $output = [];
        foreach ($settings as $setting) {
            list($block_idx, $name, $value, $context) = array_values($setting);

            $block = $blocks[$block_idx]['record'];

            $output[] = [
                'block' => $block,
                'name' => $name,
                'value' => $value,
                'context' => $context
            ];
        }

        return $output;
    }

    private function setBlockSubscription()
    {
        $mapping = $this->block_subscription_mapping;
        $blocks = $this->blocks;

        foreach ($mapping as $map) {
            $block_idx = $map['block_idx'];
            $block = $blocks[$block_idx]['record'];

            foreach ($map['subscriptions'] as $subscription_idx) {
                $subscription = FlexData::subscription($subscription_idx);

                // prevent duplicates
                if ($block->subscriptions()->where('subscription_id', $subscription->id)->count() == 0) {
                    $block->subscriptions()->save($subscription);
                }
            }
        }

        return;
    }

    public function store($type, $idx=null, $record=null)
    {
        switch ($type) {
            case 'flows':
                $this->flows[$idx]['record'] = $record;
                break;
            case 'steps':
                $this->steps[$idx]['record'] = $record;
                break;
            case 'blocks':
                $this->blocks[$idx]['record'] = $record;
                break;
            case 'block_subscription':
                $this->setBlockSubscription();
                break;
        }
    }
}
