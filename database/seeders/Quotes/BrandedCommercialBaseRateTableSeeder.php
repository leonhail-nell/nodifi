<?php

namespace Database\Seeders\Quotes;

use App\Quotes\Institutions\BrandedCommercial\Enums\AgeRange;
use App\Quotes\Institutions\BrandedCommercial\Enums\CategoryType;
use App\Quotes\Models\Rates\BrandedCommercialBaseRate;
use Illuminate\Database\Seeder;

class BrandedCommercialBaseRateTableSeeder extends Seeder
{
    public function run()
    {
        BrandedCommercialBaseRate::query()->delete();
        BrandedCommercialBaseRate::insert([
            [
                'category_type' => CategoryType::AssetBacked,
                'age_range' => AgeRange::NewAndDemo,
                'rate' => 7.45,
            ],
            [
                'category_type' => CategoryType::AssetBacked,
                'age_range' => AgeRange::FiveYearsAndNewer,
                'rate' => 8.69,
            ],
            [
                'category_type' => CategoryType::AssetBacked,
                'age_range' => AgeRange::SixYearsAndNewer,
                'rate' => 9.60,
            ],
            [
                'category_type' => CategoryType::NonAssetBacked,
                'age_range' => AgeRange::NewAndDemo,
                'rate' => 9.40,
            ],
            [
                'category_type' => CategoryType::AssetBacked,
                'age_range' => AgeRange::FiveYearsAndNewer,
                'rate' => 10.55,
            ],
            [
                'category_type' => CategoryType::AssetBacked,
                'age_range' => AgeRange::SixYearsAndNewer,
                'rate' => 11.55,
            ],
            [
                'category_type' => null,
                'age_range' => AgeRange::BfsPlus,
                'rate' => 15.98,
            ],
        ]);
    }
}
