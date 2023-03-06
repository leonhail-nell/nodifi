<?php

namespace Database\Seeders\Tenant\Fast;

use Illuminate\Database\Seeder;

class FastDatabaseSeeder extends Seeder
{
    const TENANT_NAME = 'Fast';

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
