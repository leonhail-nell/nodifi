<?php

namespace Database\Seeders;

use App\Models\Central\HemServiceability;
use Database\Seeders\Hems\LatitudeServiceabilitySeeder;
use Database\Seeders\Hems\MacquarieServiceabilitySeeder;
use Database\Seeders\Hems\PepperServiceabilitySeeder;
use Database\Seeders\Hems\PlentiServiceabilitySeeder;
use Database\Seeders\Hems\WisrServiceabilitySeeder;
use Illuminate\Database\Seeder;

class HemServiceabilitySeeder extends Seeder
{
    public function run(): void
    {
        HemServiceability::query()->delete();

        $this->call(MacquarieServiceabilitySeeder::class);
        $this->call(PlentiServiceabilitySeeder::class);
        $this->call(PepperServiceabilitySeeder::class);
        $this->call(LatitudeServiceabilitySeeder::class);
        $this->call(WisrServiceabilitySeeder::class);
    }
}
