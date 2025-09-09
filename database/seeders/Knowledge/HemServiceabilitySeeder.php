<?php

declare(strict_types=1);

namespace Database\Seeders\Knowledge;

use App\Models\Knowledge\HemServiceability;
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
