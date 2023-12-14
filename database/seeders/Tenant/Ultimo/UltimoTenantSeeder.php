<?php

namespace Database\Seeders\Tenant\Ultimo;

use Illuminate\Database\Seeder;

class UltimoTenantSeeder extends Seeder
{
    const TENANT_NAME = 'Ultimo';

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
        $this->call(ScenarioSeeder::class);

    }
}
