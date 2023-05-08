<?php

namespace Database\Seeders\Tenant\Dev\Rex;

use Illuminate\Database\Seeder;

class Rex1DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(ThemesTableSeeder::class);
        $this->call(GroupsTableSeeder::class);
    }
}
