<?php

use Database\Seeds\Tenant\Dev\Loanmarket1\Seeders\ClientSeeder;
use Database\Seeds\Tenant\Dev\Loanmarket1\Seeders\GroupsTableSeeder;
use Database\Seeds\Tenant\Dev\Loanmarket1\Seeders\OrganisationsTableSeeder;
use Database\Seeds\Tenant\Dev\Loanmarket1\Seeders\ThemesTableSeeder;
use Database\Seeds\Tenant\Dev\Loanmarket1\Seeders\UsersTableSeeder;
use Illuminate\Database\Seeder;

class Loanmarket1DatabaseSeeder extends Seeder
{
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
