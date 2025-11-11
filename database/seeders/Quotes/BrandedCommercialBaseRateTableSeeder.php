<?php

namespace Database\Seeders\Quotes;

use App\Quotes\Institutions\BrandedCommercial\Enums\AgeRange;
use App\Quotes\Institutions\BrandedCommercial\Enums\CategoryType;
use App\Quotes\Institutions\BrandedCommercial\Enums\EquifaxScoreRange;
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
                'equifax_score_range' => EquifaxScoreRange::UltraPrime,
                'age_range' => AgeRange::New,
                'rate' => 6.69,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::UltraPrime,
                'age_range' => AgeRange::UsedZeroToFourYears,
                'rate' => 6.69,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::UltraPrime,
                'age_range' => AgeRange::UsedFiveToNineYears,
                'rate' => 6.69,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::UltraPrime,
                'age_range' => AgeRange::UsedMoreThanNineYears,
                'rate' => 8.50,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierOne,
                'age_range' => AgeRange::New,
                'rate' => 6.99,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierOne,
                'age_range' => AgeRange::UsedZeroToFourYears,
                'rate' => 7.25,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierOne,
                'age_range' => AgeRange::UsedFiveToNineYears,
                'rate' => 8.90,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierOne,
                'age_range' => AgeRange::UsedMoreThanNineYears,
                'rate' => 9.45,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierTwo,
                'age_range' => AgeRange::New,
                'rate' => 7.30,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierTwo,
                'age_range' => AgeRange::UsedZeroToFourYears,
                'rate' => 8.45,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierTwo,
                'age_range' => AgeRange::UsedFiveToNineYears,
                'rate' => 9.45,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierTwo,
                'age_range' => AgeRange::UsedMoreThanNineYears,
                'rate' => 9.85,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierThree,
                'age_range' => AgeRange::New,
                'rate' => 9.25,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierThree,
                'age_range' => AgeRange::UsedZeroToFourYears,
                'rate' => 9.60,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierThree,
                'age_range' => AgeRange::UsedFiveToNineYears,
                'rate' => 10.50,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierThree,
                'age_range' => AgeRange::UsedMoreThanNineYears,
                'rate' => 10.95,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierFour,
                'age_range' => AgeRange::New,
                'rate' => 10.40,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::BfsPlus,
                'age_range' => null,
                'rate' => 15.98,
            ],
        ]);
    }
}
