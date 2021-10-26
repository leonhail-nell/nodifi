<?php

use Database\Seeds\Tenant\Plan\Seeders\ClientSeeder;
use Database\Seeds\Tenant\Plan\Seeders\GroupsTableSeeder;
use Database\Seeds\Tenant\Plan\Seeders\OrganisationsTableSeeder;
use Database\Seeds\Tenant\Plan\Seeders\ThemesTableSeeder;
use Database\Seeds\Tenant\Plan\Seeders\UsersTableSeeder;
use Illuminate\Database\Seeder;

class PlanDatabaseSeeder extends Seeder
{
    const TENANT_NAME = 'Plan';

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
