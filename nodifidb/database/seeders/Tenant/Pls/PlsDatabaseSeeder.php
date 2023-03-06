<?php

namespace Database\Seeders\Tenant\Pls;

use Illuminate\Database\Seeder;

class PlsDatabaseSeeder extends Seeder
{
    const TENANT_NAME = 'Positive Lending Solutions';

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
