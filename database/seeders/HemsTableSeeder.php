<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HemsTableSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(HemFamilySituationSeeder::class);
        $this->call(HemScaleCategorySeeder::class);
        $this->call(HemLenderScaleCriteriaSeeder::class);
        $this->call(HemLenderFamilySituationSeeder::class);
        $this->call(HemServiceabilitySeeder::class);
    }
}
