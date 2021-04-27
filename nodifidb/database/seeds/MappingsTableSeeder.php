<?php

use App\Models\Application\Mapping;
use App\Models\Application\Software;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MappingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
    //    truncate the organisations table
       DB::statement('SET FOREIGN_KEY_CHECKS=0;');
       DB::table(Resources::getTable('mappings'))->truncate();
       DB::statement('SET FOREIGN_KEY_CHECKS=1;');

       $records = $this->data();
       
       foreach($records as $record) {
           
           $mapping = new Mapping($record);
           
           $id = explode("-",$record['id']);
           $software = Software::find($id[0]);
           
           $mapping->software()->associate($software);
           
           $mapping->save();
       }
    }
    
    private function data()
    {
	    
	    // IMPORTANT : ALWAYS PUT NEW RECORDS ON THE END OF THE ARRAY.
	    // 
	    // DO NOT insert before or inbetween existing records.
	    // DO NOT remove any records (we may add soft deletes / deactivation flags later)
	    
        return array(
            [
                "id"          => "1-1",
                "method"      => "\App\Nodifi\Mapping\Salesforce\ApplicationToLeadData@map",
                "description" => "Application lead data for Nodifi Salesforce."
            ],
            [
                "id"          => "1-2",
                "method"      => "\App\Nodifi\Mapping\Salesforce\ApplicationToRelatedData@map",
                "description" => "Application related data for Nodifi Salesforce."
            ],
            [
                "id"          => "1-3",
                "method"      => "\App\Nodifi\Mapping\Salesforce\UnbounceToRelatedData@map",
                "description" => "Unbounce Application related data for Nodifi Salesforce."
            ],
            [
                "id"          => "1-4",
                "method"      => "\App\Nodifi\Mapping\Salesforce\UnbounceToFileNoteBodyData@map",
                "description" => "Unbounce Application related data for Nodifi Salesforce."
            ],
        );
    }
}
