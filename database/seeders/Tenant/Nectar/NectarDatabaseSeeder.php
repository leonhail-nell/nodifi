<?php

namespace Database\Seeders\Tenant\Nectar;

use Illuminate\Database\Seeder;

class NectarDatabaseSeeder extends Seeder
{
    const TENANT_NAME = 'Nectar';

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
