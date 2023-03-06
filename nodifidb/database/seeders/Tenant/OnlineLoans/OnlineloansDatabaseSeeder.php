<?php

namespace Database\Seeders\Tenant\OnlineLoans;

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
