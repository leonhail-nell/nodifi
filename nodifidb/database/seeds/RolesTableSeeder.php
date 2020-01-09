<?php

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
        DB::table('roles')->truncate();
        DB::table('roles')->insert([
            ['name' => 'guest'],
            ['name' => 'admin'],
            ['name' => 'broker'],
            ['name' => 'applicant'],
            ['name' => 'group_manager'],
            ['name' => 'tenant_manager'],
        ]);

        //factory(\App\Role::class, 3)->create();
    }
}
