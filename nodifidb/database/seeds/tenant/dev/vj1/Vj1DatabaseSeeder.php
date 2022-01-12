<?php

use Database\Seeds\Tenant\Dev\Vj1\Seeders\GroupsTableSeeder;
use Database\Seeds\Tenant\Dev\Vj1\Seeders\ThemesTableSeeder;
use Illuminate\Database\Seeder;

class Vj1DatabaseSeeder extends Seeder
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
