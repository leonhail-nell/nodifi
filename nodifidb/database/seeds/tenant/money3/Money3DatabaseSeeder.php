<?php

use Database\Seeds\Tenant\Money3\Seeders\ClientSeeder;
use Database\Seeds\Tenant\Money3\Seeders\GroupsTableSeeder;
use Database\Seeds\Tenant\Money3\Seeders\OrganisationsTableSeeder;
use Database\Seeds\Tenant\Money3\Seeders\ThemesTableSeeder;
use Database\Seeds\Tenant\Money3\Seeders\UsersTableSeeder;
use Illuminate\Database\Seeder;

class Money3DatabaseSeeder extends Seeder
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
