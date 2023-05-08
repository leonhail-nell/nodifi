<?php

namespace Database\Seeders\Tenant\Choice;

use Illuminate\Database\Seeder;

class ChoiceDatabaseSeeder extends Seeder
{
    const TENANT_NAME = 'Choice';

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
