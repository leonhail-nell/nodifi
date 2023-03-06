<?php

namespace Database\Seeders\Tenant\Nodifi;

use Illuminate\Database\Seeder;

class NodifiDatabaseSeeder extends Seeder
{
    const TENANT_NAME = 'Nodifi';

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
