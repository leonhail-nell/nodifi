<?php

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Lender;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LendersTableSeeeder extends Seeder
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
        DB::table(Resources::getTable('lenders'))->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $records = $this->data();

        foreach ($records as $record) {
            Lender::create($record);
        }
    }

    private function data()
    {

        // IMPORTANT : ALWAYS ADD NEW LENDERS AT THE BOTTOM

        return [
            [
                'name' => 'Other',
                'slug' => 'other',
            ],
            [
                'name' => 'Angle',
                'slug' => 'angle',
            ],
            [
                'name' => 'ANZ',
                'slug' => 'anz',
            ],
            [
                'name' => 'Macquarie',
                'slug' => 'macquarie',
            ],
            [
                'name' => 'Pepper',
                'slug' => 'pepper',
            ],
            [
                'name' => 'Metro',
                'slug' => 'metro',
            ],
            [
                'name' => 'Capital',
                'slug' => 'capital',
            ],
            [
                'name' => 'First Mac',
                'slug' => 'first-mac',
            ],
            [
                'name' => 'NAB',
                'slug' => 'nab',
            ],
            [
                'name' => 'Westpac',
                'slug' => 'westpac',
            ],
            [
                'name' => 'Plenti',
                'slug' => 'plenti',
            ],
            [
                'name' => 'Liberty',
                'slug' => 'liberty',
            ],
            [
                'name' => 'AMMF',
                'slug' => 'ammf',
            ],
            [
                'name' => 'AFS',
                'slug' => 'afs',
            ],
            [
                'name' => 'Latitude',
                'slug' => 'latitude',
            ],
            [
                'name' => 'Wisr',
                'slug' => 'wisr',
            ],
            [
                'name' => 'Resimac',
                'slug' => 'resimac',
            ],
            [
                'name' => 'Morris',
                'slug' => 'morris',
            ],
            [
                'name' => 'Society One',
                'slug' => 'society-one',
            ],
            [
                'name' => 'Now Finance',
                'slug' => 'now-finance',
            ],
        ];
    }
}
