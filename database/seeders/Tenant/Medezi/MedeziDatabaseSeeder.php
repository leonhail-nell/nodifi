<?php

namespace Database\Seeders\Tenant\Medezi;

use Illuminate\Database\Seeder;

class MedeziDatabaseSeeder extends Seeder
{
    const TENANT_NAME = 'Medezi';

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
