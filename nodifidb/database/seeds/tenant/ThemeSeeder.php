<?php

namespace Database\Seeds\Tenant;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Theme;

class ThemeSeeder extends Seeder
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

        if (!$this->integrityCheck($themeArr)) {
            throw new \Exception($this->error);
        }

        foreach ($themeArr as $record) {
            Theme::create($record);
        }
    }

    // Data that will feed THEME resource
    protected function data(): Array
    {
        return array();
    }

    // integrityCheck - theme names must be kebab-case (aside from consistency concerns, they are used as directory names by the Flex App client)

    private function integrityCheck($themesData)
    {
        foreach ($themesData as $themeData) {

            if (DataHelpers::toKebabCase($themeData['slug']) !== $themeData['slug']) {

                $this->error =  "Error: Theme slug '" . $themeData['slug'] . "' failed integrity check. All theme slugs must be kebab-case. Suggested correction: '" . DataHelpers::toKebabCase($themeData['slug']) . "'. See ThemesTableSeeder.";

                return false;
            }
        }

        return true;
    }
}
