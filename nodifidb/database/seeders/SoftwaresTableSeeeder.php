<?php

namespace Database\Seeders;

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
        // truncate the softwares table
        //    dd(Resources::getModel('softwares')->getTable());
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table(Resources::getTable('softwares'))->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $records = $this->data();

        foreach ($records as $record) {
            Software::create($record);
        }
    }

    private function data()
    {
        // IMPORTANT : DO NOT CHANGE EXISTING IDS! They are referenced by other seeders (e.g. Mappings)

        return [
            [
                'id' => '1',
                'name' => 'salesforce-nodifi',
                'description' => 'Nodifi Salesforce',
            ],
            [
                'id' => '2',
                'name' => 'okta-loanmarket',
                'description' => 'Loan Market Okta identity provider',
            ],
        ];
    }
}
