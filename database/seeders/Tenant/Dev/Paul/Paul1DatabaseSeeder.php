<?php

namespace Database\Seeders\Tenant\Dev\Paul;

use Illuminate\Database\Seeder;

class Paul1DatabaseSeeder extends Seeder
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
