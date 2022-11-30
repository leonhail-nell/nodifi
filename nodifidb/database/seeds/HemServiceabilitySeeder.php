<?php

use App\Models\Central\HemServiceability;
use Illuminate\Database\Seeder;

class HemServiceabilitySeeder extends Seeder
{
    public function run()
    {
        HemServiceability::query()->delete();

        $this->call(MacquarieServiceabilitySeeder::class);
        $this->call(PlentiServiceabilitySeeder::class);
        $this->call(PepperServiceabilitySeeder::class);
        $this->call(LatitudeServiceabilitySeeder::class);
        $this->call(WisrServiceabilitySeeder::class);
    }
}
