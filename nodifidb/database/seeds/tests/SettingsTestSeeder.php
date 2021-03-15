<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsTestSeeder extends Seeder
{

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('settings')->insert([
            [
                'settingable_id'     => 1,
                'settingable_type'   => 'users',
                'bid'                => 0
            ],
            [
                'settingable_id'     => 1,
                'settingable_type'   => 'organisations',
                'bid'                => 0
            ]
        ]);
    }
}
