<?php

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesTableSeeder extends Seeder
{

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table(Resources::getTable('roles'))->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        /**
         * Note: Rules Prefix
         *
         * 1	admin
         * 2	all (tenant)
         * 3	org (organisation)
         * 4	group
         * 5	registered (own/user)
         * 6	base (all api consumers inc. guests)
         */

        DB::table('roles')->insert([
            ['id' => '1-1', 'name' => 'admin'],              // For Nodifi developers only. Highest level access. Can CRUD all apps. Can CRUD all users.
		    ['id' => '2-1', 'name' => 'tenant-app-manager'], // Can read all users. Can CRUD all apps.
		    ['id' => '2-2', 'name' => 'tenant-app-viewer'],  // Can read all users. Can read all apps.
		    ['id' => '5-1', 'name' => 'registered'],         // Can read own user. All registered users have this role.
		    ['id' => '5-2', 'name' => 'broker'],             // Can access B2B portal and features.
		    ['id' => '5-3', 'name' => 'dealer'],             // Can access B2B portal and features.
		    ['id' => '6-1', 'name' => 'base'],               // Not actually a role, does not get related to users, it's just a container for default permissions that are applied to all API consumers (registered and unregistered).
        ]);
    }
}
