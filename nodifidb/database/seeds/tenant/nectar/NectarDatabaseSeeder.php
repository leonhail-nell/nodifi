<?php

use Database\Seeds\Tenant\Nectar\Seeders\ClientSeeder;
use Database\Seeds\Tenant\Nectar\Seeders\GroupsTableSeeder;
use Database\Seeds\Tenant\Nectar\Seeders\OrganisationsTableSeeder;
use Database\Seeds\Tenant\Nectar\Seeders\ThemesTableSeeder;
use Database\Seeds\Tenant\Nectar\Seeders\UsersTableSeeder;
use Illuminate\Database\Seeder;

class NectarDatabaseSeeder extends Seeder
{
    const TENANT_NAME = 'Nectar';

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
