<?php

use Illuminate\Database\Seeder;
use Database\Seeds\Flex\V1\Bits\ComponentsSeeder;
use Database\Seeds\Flex\V1\Bits\LayoutsAndSpacesSeeder;
use Database\Seeds\Flex\V1\Bits\SubscriptionsSeeder;

use App\Models\Flex\Component;
use App\Models\Flex\Layout;
use App\Models\Flex\Space;
use App\Models\Flex\Subscription;

class FlexSeeder extends Seeder {

    public function run() {
	    
    	// IMPORTANT : DO NOT EVER TRUNCATE DATA OR DELETE RECORDS ON PRODUCTION - IDS MAY MISALIGN WITH REFERENCES. See Database\Seeds\Flex\V1\Bits\BaseData for details.
		
        $this->call([
            ComponentsSeeder::class,
            LayoutsAndSpacesSeeder::class,
            SubscriptionsSeeder::class,
        ]);
    }
}