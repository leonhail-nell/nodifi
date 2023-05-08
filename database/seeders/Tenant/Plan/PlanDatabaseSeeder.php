<?php

namespace Database\Seeders\Tenant\Plan;

use Illuminate\Database\Seeder;

class PlanDatabaseSeeder extends Seeder
{
    const TENANT_NAME = 'Plan';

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
