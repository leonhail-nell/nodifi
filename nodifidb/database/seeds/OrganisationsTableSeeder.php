<?php

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Organisation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganisationsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // truncate the organisations table
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table(Resources::getTable('organisations'))->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $orgArr = $this->data();

        foreach($orgArr as $record) {
            Organisation::create($record);
        }
    }

    private function data()
    {
	    
	    // IMPORTANT : ALWAYS PUT NEW RECORDS ON THE END OF THE ARRAY.
	    //
	    // Existing ids must not shift 
	    // DO NOT insert before or inbetween existing records.
	    // DO NOT remove any records (we may add soft deletes / deactivation flags later)
	    
        return array(
            [
                'id'   => 1,
                'name' => 'Nodifi'
            ],
            [
                'id'   => 2,
                'name' => 'Test Org A'
            ],
            [
                'id'   => 3,
                'name' => 'Test Org B'
            ],
        );
    }
}
