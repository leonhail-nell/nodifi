<?php

namespace Database\Seeds\Flex\V1\Flows\JsonImportTest1;

use Illuminate\Database\Seeder as BaseSeeder;
use App\Http\Helpers\Console;
use App\Models\Flex\Flow;
use App\Models\Flex\Step;
use App\Models\Flex\Block;
use App\Models\Flex\Setting;

class Seeder extends BaseSeeder {
	
	CONST DATA_PATH_WINDOWS = 'Database\Seeds\Flex\V1\Flows\JsonImportTest1\Json';
	CONST DATA_PATH_LINUX 	= 'database/seeds/flex/V1/flows/JsonImportTest1/json';
	
	private $flow;
	private $steps;
	
    public function run() {
	    
        $json = $this->getJson(true);
        
        dd($json);
    }
     
    private function getJson($toArray=false) {

		$path = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;

        $fullPath = base_path()."/".$path; // absolute path is important so we can run this from processes initated from the browser 
	    
	    $jsonContents = file_get_contents($fullPath."/data.json");
	    
		return json_decode($jsonContents, $toArray);

    }
    
}