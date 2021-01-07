<?php

use Illuminate\Database\Seeder;
use Database\Seeds\Tenant\Dev\Tyson\Seeders\GroupsTableSeeder;
use Database\Seeds\Tenant\Dev\Tyson\Seeders\ThemesTableSeeder;

class TysonDatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(ThemesTableSeeder::class);
        $this->call(GroupsTableSeeder::class);
    }
}
