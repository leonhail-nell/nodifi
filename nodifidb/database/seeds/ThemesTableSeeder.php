<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Theme;

class ThemesTableSeeder extends Seeder
{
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

        foreach ($themeArr as $record) {
            Theme::create($record);
        }
    }

    private function data()
    {
        return array(
            [
                'id'              => 1,
                'name'            => 'Nodifi Default',
                'organisation_id' => 1
            ],
            [
                'id'              => 2,
                'name'            => 'Nodifi Test Theme A',
                'organisation_id' => 1
            ],
            [
                'id'              => 3,
                'name'            => 'Nodifi Test Theme B',
                'organisation_id' => 1
            ],
            [
                'id'              => 4,
                'name'            => 'Test Org A Test Theme A',
                'organisation_id' => 2
            ],
            [
                'id'              => 5,
                'name'            => 'Test Org A Test Theme B',
                'organisation_id' => 2
            ],
            [
                'id'              => 6,
                'name'            => 'Test Org B Test Theme A',
                'organisation_id' => 3
            ],
            [
                'id'              => 7,
                'name'            => 'Test Org B Test Theme B',
                'organisation_id' => 3
            ],
        );
    }
}
