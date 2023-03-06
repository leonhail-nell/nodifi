<?php

namespace Database\Seeders\Tenant\Dev\Iselect;

use Illuminate\Database\Seeder;

class Iselect1DatabaseSeeder extends Seeder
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
