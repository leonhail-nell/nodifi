<?php

namespace Database\Seeders\Tenant\Byob;

use Illuminate\Database\Seeder;

class ByobDatabaseSeeder extends Seeder
{
    const TENANT_NAME = 'BYOB';

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(OrganisationsTableSeeder::class);
        $this->call(ClientSeeder::class);
        $this->call(ThemesTableSeeder::class);
        $this->call(GroupsTableSeeder::class);
        $this->call(UsersTableSeeder::class);
    }
}
