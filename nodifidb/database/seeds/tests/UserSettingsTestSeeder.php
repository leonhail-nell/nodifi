<?php

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSettingsTestSeeder extends Seeder
{

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = Resources::getClass('users');

        CommonHelpers::truncateTable('user-settings');

        DB::table('user_settings')->insert([
            [
                'settingable_id'     => 1,
                'settingable_type'   => 'users',
                'bid'                => 0,
                'b2b'                => 1
            ],
            [
                'settingable_id'     => $users::where('username', 'user1')->first()->id,
                'settingable_type'   => 'users',
                'bid'                => 0,
                'b2b'                => 0
            ],
            [
                'settingable_id'     => 1,
                'settingable_type'   => 'organisations',
                'bid'                => 0,
                'b2b'                => 1
            ]
        ]);
    }
}
