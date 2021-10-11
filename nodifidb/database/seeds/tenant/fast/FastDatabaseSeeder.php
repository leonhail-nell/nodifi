<?php

use Database\Seeds\Tenant\Fast\Seeders\ClientSeeder;
use Database\Seeds\Tenant\Fast\Seeders\GroupsTableSeeder;
use Database\Seeds\Tenant\Fast\Seeders\OrganisationsTableSeeder;
use Database\Seeds\Tenant\Fast\Seeders\ThemesTableSeeder;
use Database\Seeds\Tenant\Fast\Seeders\UsersTableSeeder;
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
