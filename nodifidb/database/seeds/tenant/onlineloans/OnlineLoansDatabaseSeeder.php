<?php

use Illuminate\Database\Seeder;
use Database\Seeds\Tenant\OnlineLoans\Seeders\GroupsTableSeeder;
use Database\Seeds\Tenant\OnlineLoans\Seeders\ThemesTableSeeder;

class OnlineLoansDatabaseSeeder extends Seeder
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
