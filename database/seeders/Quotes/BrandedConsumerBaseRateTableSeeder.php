<?php

namespace Database\Seeders\Quotes;

use App\Quotes\Institutions\BrandedConsumer\Enums\AssetCondition;
use App\Quotes\Institutions\BrandedConsumer\Enums\CategoryType;
use App\Quotes\Institutions\BrandedConsumer\Enums\EquifaxScoreRange;
use App\Quotes\Models\Rates\BrandedConsumerBaseRate;
use Illuminate\Database\Seeder;

class BrandedConsumerBaseRateTableSeeder extends Seeder
{
    public function run()
    {
        BrandedConsumerBaseRate::query()->delete();
        BrandedConsumerBaseRate::insert([
            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::GreaterThanSevenHundredFifty,
                'asset_condition' => AssetCondition::New,
                'rate' => 8.60,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::GreaterThanSevenHundredFifty,
                'asset_condition' => AssetCondition::Used,
                'rate' => 9.40,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::GreaterThanSixHundred,
                'asset_condition' => AssetCondition::New,
                'rate' => 9.40,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::GreaterThanSixHundred,
                'asset_condition' => AssetCondition::Used,
                'rate' => 10.30,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::GreaterThanFiveHundredFifty,
                'asset_condition' => AssetCondition::New,
                'rate' => 10.40,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::GreaterThanFiveHundredFifty,
                'asset_condition' => AssetCondition::Used,
                'rate' => 10.50,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::GreaterThanOrEqualFiveHundred,
                'asset_condition' => AssetCondition::New,
                'rate' => 11.55,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::GreaterThanOrEqualFiveHundred,
                'asset_condition' => AssetCondition::Used,
                'rate' => 12.30,
            ],

            [
                'category_type' => CategoryType::NonAssetBacked,
                'equifax_score_range' => EquifaxScoreRange::GreaterThanSevenHundredFifty,
                'asset_condition' => AssetCondition::New,
                'rate' => 9.75,
            ],

            [
                'category_type' => CategoryType::NonAssetBacked,
                'equifax_score_range' => EquifaxScoreRange::GreaterThanSevenHundredFifty,
                'asset_condition' => AssetCondition::Used,
                'rate' => 11.0,
            ],

            [
                'category_type' => CategoryType::NonAssetBacked,
                'equifax_score_range' => EquifaxScoreRange::GreaterThanSixHundred,
                'asset_condition' => AssetCondition::New,
                'rate' => 10.65,
            ],

            [
                'category_type' => CategoryType::NonAssetBacked,
                'equifax_score_range' => EquifaxScoreRange::GreaterThanSixHundred,
                'asset_condition' => AssetCondition::Used,
                'rate' => 11.60,
            ],

            [
                'category_type' => CategoryType::NonAssetBacked,
                'equifax_score_range' => EquifaxScoreRange::GreaterThanFiveHundredFifty,
                'asset_condition' => AssetCondition::New,
                'rate' => 10.90,
            ],

            [
                'category_type' => CategoryType::NonAssetBacked,
                'equifax_score_range' => EquifaxScoreRange::GreaterThanFiveHundredFifty,
                'asset_condition' => AssetCondition::Used,
                'rate' => 11.85,
            ],

            [
                'category_type' => CategoryType::NonAssetBacked,
                'equifax_score_range' => EquifaxScoreRange::GreaterThanOrEqualFiveHundred,
                'asset_condition' => AssetCondition::New,
                'rate' => 12.10,
            ],

            [
                'category_type' => CategoryType::NonAssetBacked,
                'equifax_score_range' => EquifaxScoreRange::GreaterThanOrEqualFiveHundred,
                'asset_condition' => AssetCondition::Used,
                'rate' => 13.45,
            ],

            [
                'category_type' => null,
                'equifax_score_range' => EquifaxScoreRange::BfsPlus,
                'asset_condition' => AssetCondition::New,
                'rate' => 15.98,
            ],
        ]);
    }
}
