<?php

use Database\Seeds\Tenant\Onlineloans\Seeders\ClientSeeder;
use Database\Seeds\Tenant\Onlineloans\Seeders\GroupsTableSeeder;
use Database\Seeds\Tenant\Onlineloans\Seeders\OrganisationsTableSeeder;
use Database\Seeds\Tenant\Onlineloans\Seeders\ThemesTableSeeder;
use Database\Seeds\Tenant\Onlineloans\Seeders\UsersTableSeeder;
use Illuminate\Database\Seeder;

class OnlineloansDatabaseSeeder extends Seeder
{
    const TENANT_NAME = 'Online Loans';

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
