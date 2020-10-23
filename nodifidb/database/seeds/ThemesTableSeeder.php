<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Theme;
use App\Http\Helpers\DataHelpers;

class ThemesTableSeeder extends Seeder
{
	private $errors='';
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // truncate the themes table
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table(Resources::getTable('themes'))->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $themeArr = $this->data();
        
        if (!$this->integrityCheck($themeArr)) {
	        throw new \Exception($this->error);
        } 

        foreach ($themeArr as $record) {
            Theme::create($record);
        }
    }

    private function data()
    {

    // IMPORTANT : ALWAYS PUT NEW RECORDS ON THE END OF THE ARRAY.
    //
    // Existing ids MUST NOT shift 
    // DO NOT insert before or inbetween existing records.
    // DO NOT remove any records (we may add soft deletes / deactivation flags later)
    // Theme names MUST be kebab-case (the integrityCheck will catch this)
	    
        return array(
            [
                'id'              => 1,
                'name'            => 'nodifi-default',
                'organisation_id' => 1
            ],
            [
                'id'              => 2,
                'name'            => 'nodifi-test-theme-a',
                'organisation_id' => 1
            ],
            [
                'id'              => 3,
                'name'            => 'nodifi-test-theme-b',
                'organisation_id' => 1
            ],
            [
                'id'              => 4,
                'name'            => 'test-org-a-test-theme-a',
                'organisation_id' => 2
            ],
            [
                'id'              => 5,
                'name'            => 'test-org-a-test-theme-b',
                'organisation_id' => 2
            ],
            [
                'id'              => 6,
                'name'            => 'test-org-b-test-theme-a',
                'organisation_id' => 3
            ],
            [
                'id'              => 7,
                'name'            => 'test-org-a-test-theme-b',
                'organisation_id' => 3
            ],
        );
        
    }
    
    // integrityCheck - theme names must be kebab-case (aside from consistency concerns, they are used as directory names by the Flex App client)
         
    private function integrityCheck($themesData) {
	    
	  	foreach($themesData as $themeData) {
		  	
		  	if (DataHelpers::toKebabCase($themeData['name']) !== $themeData['name']) {
			  	
			  	$this->error =  "Error: Theme name '".$themeData['name']."' failed integrity check. All theme names must be kebab-case. Suggested correction: '".DataHelpers::toKebabCase($themeData['name'])."'. See ThemesTableSeeder.";
			  	
			  	return false;
		  	}
	  	}
	  	
	  	return true;
	    
    }
    
    
}
