<?php

namespace Database\Seeds\Flex\V1\Flows\Dave1Test1\Bits;

class BaseData {
	
	
	
	
	
	
	// !!!!!!!!!!!! - just build a tool to seed from a json config. We still need the databases so things liek the step statuses can reference the step records in the database/api
	
	
	
	
	
	
    const FLOW = [
        'slug' 			=> 'dave-1-test-1', 
        'description' 	=> "Dave's Test", 
        'controller'  	=> 'Dave1Test1FlowController'
    ];
    
    const STEPS = [
        [
	        'attributes' => [
		        'name' => 'Step A', 
		        'layout_id' => 2, 
		        'index' => 1,
	        },
	        'blocks' => [
		        'blocks'
	        ]
	        
        ],
        ['name' => 'Step B', 'layout_id' => 2, 'index' => 2],
        ['name' => 'Step C', 'layout_id' => 2, 'index' => 3],
        ['name' => 'Step D', 'layout_id' => 2, 'index' => 4]
    ];

/*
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
*/
}