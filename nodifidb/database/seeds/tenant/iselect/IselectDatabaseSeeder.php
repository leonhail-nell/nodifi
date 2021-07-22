<?php

use Database\Seeds\Tenant\Iselect\Seeders\ClientSeeder;
use Database\Seeds\Tenant\Iselect\Seeders\GroupsTableSeeder;
use Database\Seeds\Tenant\Iselect\Seeders\OrganisationsTableSeeder;
use Database\Seeds\Tenant\Iselect\Seeders\ThemesTableSeeder;
use Database\Seeds\Tenant\Iselect\Seeders\UsersTableSeeder;
use Illuminate\Database\Seeder;

class IselectDatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(ClientSeeder::class);
        $this->call(ThemesTableSeeder::class);
        $this->call(GroupsTableSeeder::class);
        $this->call(UsersTableSeeder::class);
        $this->call(OrganisationsTableSeeder::class);
    }
}
