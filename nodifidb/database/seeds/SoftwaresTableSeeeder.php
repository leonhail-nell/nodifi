<?php

use App\Http\Helpers\JsonApi\Resources;

use App\Models\Application\Software;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SoftwaresTableSeeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       // truncate the organisations table
    //    dd(Resources::getModel('softwares')->getTable());
       DB::statement('SET FOREIGN_KEY_CHECKS=0;');
       DB::table(Resources::getTable('softwares'))->truncate();
       DB::statement('SET FOREIGN_KEY_CHECKS=1;');
       
       $records = $this->data();

       foreach($records as $record) {
            Software::updateOrcreate($record);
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
                "name" => "salesforce-nodifi",
                "description" => "Nodifi Salesforce"
            ],
            [
                "name" => "okta-loanmarket",
                "description" => "Loan Market Okta identity provider"
            ]
        );
    }
}
