<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganisationsThemesGroupsTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call(LocalUserSeeder::class);
        $this->call(OrganisationsTableSeeder::class);
        $this->call(ThemesTableSeeder::class);
        $this->call(GroupsTableSeeder::class);

        DB::table('organisation_user')->insert([
            [
                'organisation_id' => 1,
                'user_id'         => 1
            ]
        ]);

        DB::table('group_theme')->insert([
            [
                'group_id' => 1,
                'theme_id' => 1
            ],
            [
                'group_id' => 1,
                'theme_id' => 2
            ],
            [
                'group_id' => 1,
                'theme_id' => 3
            ],
            [
                'group_id' => 2,
                'theme_id' => 1
            ],
            [
                'group_id' => 2,
                'theme_id' => 2
            ],
            [
                'group_id' => 3,
                'theme_id' => 1
            ],
            [
                'group_id' => 3,
                'theme_id' => 3
            ]
        ]);
    }
}
