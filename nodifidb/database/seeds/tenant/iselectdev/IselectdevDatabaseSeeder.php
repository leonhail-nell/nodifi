<?php

use Illuminate\Database\Seeder;
use Database\Seeds\Tenant\Iselectdev\Seeders\GroupsTableSeeder;
use Database\Seeds\Tenant\Iselectdev\Seeders\ThemesTableSeeder;

class IselectdevDatabaseSeeder extends Seeder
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
