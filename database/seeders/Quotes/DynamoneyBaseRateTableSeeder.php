<?php

namespace Database\Seeders\Quotes;

use App\Quotes\Institutions\Dynamoney\Enums\Category;
use App\Quotes\Institutions\Dynamoney\Enums\VehicleAge;
use App\Quotes\Models\Rates\DynamoneyBaseRate;
use Illuminate\Database\Seeder;

class DynamoneyBaseRateTableSeeder extends Seeder
{
    public function run()
    {
        DynamoneyBaseRate::query()->delete();
        DynamoneyBaseRate::insert([
            [
                'category' => Category::TierOne,
                'term' => VehicleAge::NewZeroToTwoYears,
                'rate' => 6.69,
            ],
            [
                'category' => Category::TierOne,
                'term' => VehicleAge::UsedOverThreeYears,
                'rate' => 8.79,
            ],
            [
                'category' => Category::TierTwo,
                'term' => VehicleAge::NewZeroToTwoYears,
                'rate' => 6.69,
            ],
            [
                'category' => Category::TierTwo,
                'term' => VehicleAge::UsedOverThreeYears,
                'rate' => 8.79,
            ],
            [
                'category' => Category::TierThree,
                'term' => VehicleAge::New,
                'rate' => 8.99,
            ],
            [
                'category' => Category::TierThree,
                'term' => VehicleAge::Used,
                'rate' => 10.59,
            ],
            [
                'category' => Category::TierFour,
                'term' => VehicleAge::New,
                'rate' => 11.39,
            ],
            [
                'category' => Category::TierFour,
                'term' => VehicleAge::Used,
                'rate' => 12.79,
            ],
        ]);
    }
}
