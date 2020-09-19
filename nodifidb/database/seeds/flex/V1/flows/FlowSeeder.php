<?php

use Illuminate\Database\Seeder;
use Database\Seeds\Flex\V1\Flows\Flex1Test1\Seeder as Flex1Test1Seeder;
use Database\Seeds\Flex\V1\Flows\ConsumerAsset1\Seeder as ConsumerAsset1Seeder;
use Database\Seeds\Flex\V1\Flows\Dave1Test1\Seeder as Dave1Test1Seeder;
use Database\Seeds\Flex\V1\Flows\JsonImportTest1\Seeder as JsonImportTest1;


use App\Models\Flex\Flow;
use App\Models\Flex\Step;
use App\Models\Flex\Block;
use App\Models\Flex\Setting;

class FlowSeeder extends Seeder
{

    public function run()
    {
	    if(!App::environment('prod', 'production')) {
		    
	    	$this->resetFlowTables(); // FOR TESTING ONLY! - this can misalign ids (e.g. if a step is insterted inbetween 2 existing steps, this will offset the auto increment, then anything referencing the steps will be misaligned
	    }
	    
        $this->call([
            Flex1Test1Seeder::class,
            // ConsumerAsset1Seeder::class,
            JsonImportTest1::class,
        ]);
    }
    
    protected function resetFlowTables() {
	
		DB::statement('SET FOREIGN_KEY_CHECKS=0;');
		
		Flow::query()->truncate();
		Step::query()->truncate();
		Block::query()->truncate();
		Setting::query()->truncate();
		DB::table('flx1_block_subscription')->truncate(); // temp for testing
		
		DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
