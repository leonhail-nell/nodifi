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
		    
	    	$this->resetFlowTables(); // careful. This may reset referenced ids. Restricted to !production ATM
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
		
		DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
