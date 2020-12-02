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

        DB::table('roles')->insert([
            ['name' => 'admin'],              // For Nodifi developers only. Highest level access. Can CRUD all apps. Can CRUD all users.
		    ['name' => 'tenant-app-manager'], // Can read all users. Can CRUD all apps.
		    ['name' => 'tenant-app-viewer'],  // Can read all users. Can read all apps.
		    ['name' => 'registered'],         // Can read own user. All registered users have this role.
		    ['name' => 'app-contributor'],    // Can read own apps. Most standard registered users will have this role.
		    ['name' => 'broker'],             // Can access B2B portal and features.
		    ['name' => 'dealer'],             // Can access B2B portal and features.
		    ['name' => 'base'],               // Not actually a role, does not get related to users, it's just a container for default permissions that are applied to all API consumers (registered and unregistered).

            // will add more roles later
        ]);
    }
}
