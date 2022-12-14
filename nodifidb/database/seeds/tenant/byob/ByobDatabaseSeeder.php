<?php

use Database\Seeds\Tenant\Byob\Seeders\ClientSeeder;
use Database\Seeds\Tenant\Byob\Seeders\GroupsTableSeeder;
use Database\Seeds\Tenant\Byob\Seeders\OrganisationsTableSeeder;
use Database\Seeds\Tenant\Byob\Seeders\ThemesTableSeeder;
use Database\Seeds\Tenant\Byob\Seeders\UsersTableSeeder;
use Illuminate\Database\Seeder;

class ByobDatabaseSeeder extends Seeder
{
    const TENANT_NAME = 'BYOB';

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
