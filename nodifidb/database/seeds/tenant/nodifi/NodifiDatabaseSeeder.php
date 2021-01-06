<?php

use Illuminate\Database\Seeder;
use Database\Seeds\Tenant\Nodifi\Seeders\GroupsTableSeeder;
use Database\Seeds\Tenant\Nodifi\Seeders\ThemesTableSeeder;

class NodifiDatabaseSeeder extends Seeder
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
