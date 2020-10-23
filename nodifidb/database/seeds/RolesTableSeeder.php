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
            ['name' => 'admin'],
            ['name' => 'guest'],
            ['name' => 'broker'],
            ['name' => 'applicant'],
            ['name' => 'group_manager'],
            ['name' => 'tenant_manager'],
            ['name' => 'staff']
        ]);

        //factory(\App\Role::class, 3)->create();
    }
}
