<?php

namespace Database\Seeders\Tenant\Demo;

use Illuminate\Database\Seeder;

class DemoDatabaseSeeder extends Seeder
{
    const TENANT_NAME = 'Demo';

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(OrganisationsTableSeeder::class);
        $this->call(ClientSeeder::class);
        $this->call(ThemesTableSeeder::class);
        $this->call(GroupsTableSeeder::class);
        $this->call(UsersTableSeeder::class);
    }
}
