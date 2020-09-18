<?php

namespace Database\Seeds\Flex\V1\Flows\ConsumerAsset1\Bits;

use Database\Seeds\Flex\V1\Flows\Bits\Container;

class DataContainer extends Container {
	
	protected $step = 0;
	
    protected $flows = [
        ['slug' => 'consumer-asset-1', 'description' => 'Consumer asset flow for Nodifi B2B app.', 'controller'  => 'ConsumerAsset1FlowController',]
    ];

    protected $steps = [
        ['flow_idx' => 0, 'layout_idx' => 1, 'index' =>  1, 'name' => 'Loan Requirements'],
        ['flow_idx' => 0, 'layout_idx' => 1, 'index' =>  2, 'name' => 'Roles'],
        ['flow_idx' => 0, 'layout_idx' => 1, 'index' =>  3, 'name' => 'Address History'],
        ['flow_idx' => 0, 'layout_idx' => 1, 'index' =>  4, 'name' => 'Financial Objects'],
        ['flow_idx' => 0, 'layout_idx' => 1, 'index' =>  5, 'name' => 'References'],
        ['flow_idx' => 0, 'layout_idx' => 1, 'index' =>  6, 'name' => 'Direct Debit'],
        ['flow_idx' => 0, 'layout_idx' => 1, 'index' =>  7, 'name' => 'Indicative Quote'],
        ['flow_idx' => 0, 'layout_idx' => 1, 'index' =>  8, 'name' => 'Submit'],
    ];
    
    protected $blocks = [
	    
	    // step 1 (index 0) blocks 0-7
	    
        ['step_idx' => 0, 'component_idx' => 8, 'space_idx' => 0, 'order' => 1], // Header1
        ['step_idx' => 0, 'component_idx' => 5, 'space_idx' => 2, 'order' => 1], // TestEditor1 
        ['step_idx' => 0, 'component_idx' => 3, 'space_idx' => 2, 'order' => 2], // StepIncrementer1
        ['step_idx' => 0, 'component_idx' => 0, 'space_idx' => 3, 'order' => 1], // HelloWorld1
        ['step_idx' => 0, 'component_idx' => 4, 'space_idx' => 3, 'order' => 2], // StepSelector1
        ['step_idx' => 0, 'component_idx' => 1, 'space_idx' => 4, 'order' => 1], // HelloWorld2
        ['step_idx' => 0, 'component_idx' => 2, 'space_idx' => 4, 'order' => 2], // HelloWorld3
        ['step_idx' => 0, 'component_idx' => 9, 'space_idx' => 1, 'order' => 1], // Footer1
	    
	    // step 2 (index 1) blocks 8-15
	    
        ['step_idx' => 1, 'component_idx' => 8, 'space_idx' => 0, 'order' => 1], // Header1
        ['step_idx' => 1, 'component_idx' => 5, 'space_idx' => 2, 'order' => 2], // TestEditor1 
        ['step_idx' => 1, 'component_idx' => 3, 'space_idx' => 2, 'order' => 1], // StepIncrementer1
        ['step_idx' => 1, 'component_idx' => 0, 'space_idx' => 3, 'order' => 2], // HelloWorld1
        ['step_idx' => 1, 'component_idx' => 4, 'space_idx' => 3, 'order' => 1], // StepSelector1
        ['step_idx' => 1, 'component_idx' => 1, 'space_idx' => 4, 'order' => 1], // HelloWorld2
        ['step_idx' => 1, 'component_idx' => 2, 'space_idx' => 4, 'order' => 2], // HelloWorld3
        ['step_idx' => 1, 'component_idx' => 9, 'space_idx' => 1, 'order' => 1], // Footer1
    ];

    protected $block_subscription_mapping = [
	    
	    // step 1 (index 0)
	    
        ['block_idx' => 1, 'subscriptions' => [0]], // TestEditor1 
        ['block_idx' => 2, 'subscriptions' => [1]],
        ['block_idx' => 4, 'subscriptions' => [1]],
	    
	    // step 1 (index 0)
	    
        ['block_idx' => 9, 'subscriptions' => [0]], // TestEditor1 
        ['block_idx' => 10, 'subscriptions' => [1]],
        ['block_idx' => 12, 'subscriptions' => [1]],
    ];

    protected $settings = [
	    
        ['block_idx' => 0, 'name' => 'showLeftSideBarToggleButton', 'value' => 1, 'context' => 'component'],
        ['block_idx' => 0, 'name' => 'showLeftSideBarMinimiseButton', 'value' => 1, 'context' => 'component'],
        
        ['block_idx' => 8, 'name' => 'showLeftSideBarToggleButton', 'value' => 1, 'context' => 'component'],
        ['block_idx' => 8, 'name' => 'showLeftSideBarMinimiseButton', 'value' => 1, 'context' => 'component'],
    ];
/*
    protected $blocks = [
	    
	    // step 1 ////////////////////////////////////////////////////////////////////////
	    
	    // Page
	    
        ['step_idx' => 0, 'component_idx' => 0, 'space_idx' => 2, 'order' => 1], // HelloWorld1 component
        ['step_idx' => 0, 'component_idx' => 3, 'space_idx' => 2, 'order' => 2], // StepIncrementer1 component
        
        // LeftSideBar
        
        ['step_idx' => 0, 'component_idx' => 7, 'space_idx' => 3, 'order' => 1], // StepSelector1 component
	    
	    // step 2 ////////////////////////////////////////////////////////////////////////
	    
	    // Page
	    
        ['step_idx' => 0, 'component_idx' => 1, 'space_idx' => 2, 'order' => 1], // HelloWorld1 component
        ['step_idx' => 0, 'component_idx' => 3, 'space_idx' => 2, 'order' => 2], // StepIncrementer1 component
        
        // LeftSideBar
        
        ['step_idx' => 0, 'component_idx' => 7, 'space_idx' => 3, 'order' => 1], // StepSelector1 component
	    
	    // step 3 ////////////////////////////////////////////////////////////////////////
	    
	    // Page
	    
        ['step_idx' => 0, 'component_idx' => 2, 'space_idx' => 2, 'order' => 1], // HelloWorld1 component
        ['step_idx' => 0, 'component_idx' => 3, 'space_idx' => 2, 'order' => 2], // StepIncrementer1 component
        
        // LeftSideBar
        
        ['step_idx' => 0, 'component_idx' => 7, 'space_idx' => 3, 'order' => 1], // StepSelector1 component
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
*/
    
/*
    protected defaultBlockWithComponentId() {
	    
	    
    }
*/
}