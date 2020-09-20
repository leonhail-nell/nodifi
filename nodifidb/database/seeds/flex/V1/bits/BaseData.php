<?php

namespace Database\Seeds\Flex\V1\Bits;

use App\Models\Flex\Layout;
use App\Models\Flex\Space;
use App\Models\Flex\Component;
use App\Models\Flex\Subscription;

class BaseData {
	
    // IMPORTANT : DO NOT EVER TRUNCATE DATA OR DELETE RECORDS ON PRODUCTION - IDS MAY MISALIGN WITH REFERENCES
    //
    // Note for editing:
    //
    // You can safely put new records at any index in the arrays below (though unless there's a good reason, please append them to the end for better alignment wiht the database records).
    // Existing records won't be touched (other than the layout_space pivot table).
    // so even if the records in the arrays here change index, their existing autoincremented ids in the database remain untouched, so any references won't be affected.
    // Please DO NOT change the below to reference indexes between the arrays (e.g. between LAYOUT_SPACE_MAPPING and LAYOUTS). This can also result in misalignemnt.
        
    const LAYOUTS = [
        ['name' => 'FullWidth1'],
        ['name' => 'LeftSideBar1'],
        ['name' => 'RightSideBar1'],
        ['name' => 'DualSideBar1'],
    ];
        
    const SPACES = [
        ['name' => 'Header'],
        ['name' => 'Footer'],
        ['name' => 'Page'],
        ['name' => 'LeftSideBar'],
        ['name' => 'RightSideBar'],
    ];

    const LAYOUT_SPACE_MAPPING = [
        ['layout_name' => 'FullWidth1', 	'space_names' => ['Header', 'Footer', 'Page']],
        ['layout_name' => 'LeftSideBar1', 	'space_names' => ['Header', 'Footer', 'Page', 'LeftSideBar']],
        ['layout_name' => 'RightSideBar1', 	'space_names' => ['Header', 'Footer', 'Page', 'RightSideBar']],
        ['layout_name' => 'DualSideBar1', 	'space_names' => ['Header', 'Footer', 'Page', 'LeftSideBar', 'RightSideBar']],
    ];

    const COMPONENTS = [
        ['name' => 'HelloWorld1'],
        ['name' => 'HelloWorld2'],
        ['name' => 'HelloWorld3'],
        ['name' => 'StepIncrementer1'],
        ['name' => 'StepSelector1'],
        ['name' => 'TestEditor1'],
        ['name' => 'PurchaseEditor1'],
        ['name' => 'CreditHistoryEditor1'],
        ['name' => 'Header1'],
        ['name' => 'Footer1'],
        ['name' => 'EmploymentHistoryEditor1'],
        ['name' => 'ResidentialHistoryEditor1'],
        ['name' => 'LoanEditor1'],
    ];

    const SUBSCRIPTIONS = [
        ['name' => 'Stepable'],
        ['name' => 'Navable'],
        ['name' => 'Appable'],
    ];

    static function layout($idx)
    {
        if (is_null($idx)) return null;

        $name = SELF::LAYOUTS[$idx]['name'];
        return Layout::where('name', $name)->first();
    }

    static function space($idx)
    {
        if (is_null($idx)) return null;

        $name = SELF::SPACES[$idx]['name'];
        return Space::where('name', $name)->first();
    }

    static function component($idx)
    {
        if (is_null($idx)) return null;

        $name = SELF::COMPONENTS[$idx]['name'];
        return Component::where('name', $name)->first();
    }

    static function subscription($idx)
    {
        if (is_null($idx)) return null;

        $name = SELF::SUBSCRIPTIONS[$idx]['name'];
        return Subscription::where('name', $name)->first();
    }

    static function setLayoutSpace()
    {
	    // we can safely truncate the pivot (it only contains references, not referenced values). 
	    // This will prevent duplicates and then once reseeded, will give us a fresh and complete relationship set between Layouts ans Spaces as dictated by the LAYOUT_SPACE_MAPPING
	    // It also allows us to correct mistakes in LAYOUT_SPACE_MAPPING, as all errors will be truncated ourt before the corrected re-seed.
	    
        \DB::table('flx1_layout_space')->truncate(); 
        
        $mapping = SELF::LAYOUT_SPACE_MAPPING;

        foreach ($mapping as $map) {
	        
	        $layout = Layout::where('name', $map['layout_name'])->first();
	        
	        foreach($map['space_names'] as $spaceName) {
	        
	        	$space = Space::where('name', $spaceName)->first();
				
				$layout->spaces()->save($space); 
	        
	        }

        }

        return;
    }
}
