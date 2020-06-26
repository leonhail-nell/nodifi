<?php

namespace Database\Seeds\Flex\V1\Flows\Flex1Test1\Bits;

use Database\Seeds\Flex\V1\Flows\Bits\Container;

class DataContainer extends Container {
    protected $flows = [
        ['slug' => 'flex-1-test-1', 'description' => 'Tests', 'controller'  => 'Flex1Test1FlowController',]
    ];

    protected $steps = [
        ['flow_idx' => 0, 'layout_idx' => 3, 'index' =>  1, 'name' => 'Test Step A'],
        ['flow_idx' => 0, 'layout_idx' => 3, 'index' =>  2, 'name' => 'Test Step B'],
        ['flow_idx' => 0, 'layout_idx' => 1, 'index' =>  3, 'name' => 'Purchase Details'],
        ['flow_idx' => 0, 'layout_idx' => 0, 'index' =>  4, 'name' => 'Credit History Details']
    ];

    protected $blocks = [
        ['step_idx' => 0, 'component_idx' => 8, 'space_idx' => 0, 'order' => 1],
        ['step_idx' => 0, 'component_idx' => 5, 'space_idx' => 2, 'order' => 1],
        ['step_idx' => 0, 'component_idx' => 3, 'space_idx' => 2, 'order' => 2],
        ['step_idx' => 0, 'component_idx' => 0, 'space_idx' => 3, 'order' => 1],
        ['step_idx' => 0, 'component_idx' => 4, 'space_idx' => 3, 'order' => 2],
        ['step_idx' => 0, 'component_idx' => 1, 'space_idx' => 4, 'order' => 1],
        ['step_idx' => 0, 'component_idx' => 2, 'space_idx' => 4, 'order' => 2],
        ['step_idx' => 0, 'component_idx' => 9, 'space_idx' => 1, 'order' => 1],
    ];

    protected $block_subscription_mapping = [
        ['block_idx' => 1, 'subscriptions' => [0]],
        ['block_idx' => 2, 'subscriptions' => [1]],
        ['block_idx' => 4, 'subscriptions' => [1]],
    ];

    protected $settings = [
        ['block_idx' => 0, 'name' => 'showLeftSideBarToggleButton', 'value' => 1, 'context' => 'component'],
        ['block_idx' => 0, 'name' => 'showLeftSideBarMinimiseButton', 'value' => 1, 'context' => 'component']
    ];
}