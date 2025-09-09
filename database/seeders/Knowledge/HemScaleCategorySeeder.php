<?php

declare(strict_types=1);

namespace Database\Seeders\Knowledge;

use App\Models\Knowledge\HemScaleCategory;
use App\Nodifi\Serviceability\Calculator\Hems\Scales\Scaling;
use App\Nodifi\Serviceability\Calculator\Hems\Scales\ScalingState;
use App\Nodifi\Serviceability\Calculator\Hems\Scales\State;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class HemScaleCategorySeeder extends Seeder
{
    public function run(): void
    {
        HemScaleCategory::insert([
            ['id' => 1, 'type' => Scaling::class, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 2, 'type' => State::class, 'created_at' => Date::now(), 'updated_at' => Date::now()],
            ['id' => 3, 'type' => ScalingState::class, 'created_at' => Date::now(), 'updated_at' => Date::now()],
        ]);
    }
}
