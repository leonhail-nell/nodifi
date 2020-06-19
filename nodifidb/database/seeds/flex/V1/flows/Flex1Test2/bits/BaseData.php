<?php

namespace Database\Seeds\Flex\V1\Flows\Flex1Test2\Bits;

class BaseData {
    const FLOWS = [
        ['slug' => 'flex-1-test-2', 'description' => 'Tests', 'controller'  => 'Flex1Test2FlowController',]
    ];
	
	// PROBLEM
	// This approach relies on specific targeting of the ids e.g. 'flow_id' => 1.
	// This id will be different on different environments. We cant do that (the git tracked file would need updating each time someone pulled it o their env)
	
    const STEPS = [
        ['flow_id' => 1, 'layout_id' => 4, 'index' =>  1, 'name' => 'Test Step A'],
        ['flow_id' => 1, 'layout_id' => 4, 'index' =>  2, 'name' => 'Test Step B'],
        ['flow_id' => 1, 'layout_id' => 2, 'index' =>  3, 'name' => 'Purchase Details'],
        ['flow_id' => 1, 'layout_id' => 1, 'index' =>  4, 'name' => 'Credit History Details']
    ];

    const BLOCKS = [
        ['step_id' => 1, 'component_id' => 9, 'space_id' => 1, 'subscription_id' => null, 'order' => 1],
        ['step_id' => 1, 'component_id' => 6, 'space_id' => 3, 'subscription_id' => 1, 'order' => 1],
        ['step_id' => 1, 'component_id' => 4, 'space_id' => 3, 'subscription_id' => 2, 'order' => 2],
        ['step_id' => 1, 'component_id' => 1, 'space_id' => 4, 'subscription_id' => null, 'order' => 1],
        ['step_id' => 1, 'component_id' => 5, 'space_id' => 4, 'subscription_id' => 2, 'order' => 2],
        ['step_id' => 1, 'component_id' => 2, 'space_id' => 5, 'subscription_id' => null, 'order' => 1],
        ['step_id' => 1, 'component_id' => 3, 'space_id' => 5, 'subscription_id' => null, 'order' => 2],
        ['step_id' => 1, 'component_id' => 10, 'space_id' => 2, 'subscription_id' => null, 'order' => 1],
    ];

    const SETTINGS = [
        ['block_id' => 1, 'name' => 'showLeftSideBarToggleButton', 'value' => 1, 'context' => 'component'],
        ['block_id' => 1, 'name' => 'showLeftSideBarMinimiseButton', 'value' => 1, 'context' => 'component']
    ];
}