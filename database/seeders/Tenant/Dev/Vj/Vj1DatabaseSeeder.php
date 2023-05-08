<?php

namespace Database\Seeders\Tenant\Dev\Vj;

use Illuminate\Database\Seeder;

class Vj1DatabaseSeeder extends Seeder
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
