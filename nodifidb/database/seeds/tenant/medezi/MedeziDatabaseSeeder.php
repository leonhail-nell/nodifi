<?php

use Database\Seeds\Tenant\Medezi\Seeders\ClientSeeder;
use Database\Seeds\Tenant\Medezi\Seeders\GroupsTableSeeder;
use Database\Seeds\Tenant\Medezi\Seeders\OrganisationsTableSeeder;
use Database\Seeds\Tenant\Medezi\Seeders\ThemesTableSeeder;
use Database\Seeds\Tenant\Medezi\Seeders\UsersTableSeeder;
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
