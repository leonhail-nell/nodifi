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
    //    truncate the mappings table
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
	    
	    // Prefix the Mappings with the id of the Software the belong to
	    
        return array(
	        
	        // 1-*
	        // salesforce-nodifi
	        
            [
                "id"          => "1-1",
                "method"      => "\App\Nodifi\Mapping\Salesforce\ApplicationLeadData@map",
                "description" => "Application lead data for Nodifi Salesforce."
            ],
            [
                "id"          => "1-2",
                "method"      => "\App\Nodifi\Mapping\Salesforce\ApplicationToRelatedData@map",
                "description" => "Application related data for Nodifi Salesforce."
            ],
            [
                "id"          => "1-3",
                "method"      => "\App\Nodifi\Mapping\Salesforce\ApplicationToUnbounceRelatedData@map",
                "description" => "Unbounce Application related data for Nodifi Salesforce."
            ],
            [
                "id"          => "1-4",
                "method"      => "\App\Nodifi\Mapping\Salesforce\ApplicationToUnbounceFileNote@map",
                "description" => "Unbounce Application related data for Nodifi Salesforce."
            ],
            [
                "id"          => "1-5",
                "method"      => "\App\Nodifi\Mapping\Salesforce\LeadToCaseData@map",
                "description" => "Complex Scenario Case data for Nodifi Salesforce."
            ],
            [
                "id"          => "1-6",
                "method"      => "\App\Nodifi\Mapping\Salesforce\LeadToLeadData@map",
                "description" => "Tick n Flick Application lead data for Nodifi Salesforce."
            ],
            [
                "id"          => "1-7",
                "method"      => "\App\Nodifi\Mapping\Salesforce\LeadToRelatedData@map",
                "description" => "Tick n Flick Application related data for Nodifi Salesforce."
            ],
            [
                "id"          => "1-8",
                "method"      => "\App\Nodifi\Mapping\Salesforce\FrontendSubmission@map",
                "description" => "Frontend Submission for Nodifi Salesforce."
            ],
            
	        // 2-*
	        // okta-loanmarket
        );
    }
}
