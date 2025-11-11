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
                'equifax_score_range' => EquifaxScoreRange::UltraPrime,
                'asset_condition' => AssetCondition::New,
                'rate' => 8.10,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::UltraPrime,
                'asset_condition' => AssetCondition::UsedZeroToFourYears,
                'rate' => 8.10,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::UltraPrime,
                'asset_condition' => AssetCondition::UsedFiveToNineYears,
                'rate' => 8.10,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::UltraPrime,
                'asset_condition' => AssetCondition::UsedMoreThanNineYears,
                'rate' => 9.25,
            ],
            
            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierOne,
                'asset_condition' => AssetCondition::New,
                'rate' => 8.25,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierOne,
                'asset_condition' => AssetCondition::UsedZeroToFourYears,
                'rate' => 8.75,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierOne,
                'asset_condition' => AssetCondition::UsedFiveToNineYears,
                'rate' => 9.45,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierOne,
                'asset_condition' => AssetCondition::UsedMoreThanNineYears,
                'rate' => 10.29,
            ],
            
            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierTwo,
                'asset_condition' => AssetCondition::New,
                'rate' => 9.25,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierTwo,
                'asset_condition' => AssetCondition::UsedZeroToFourYears,
                'rate' => 9.65,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierTwo,
                'asset_condition' => AssetCondition::UsedFiveToNineYears,
                'rate' => 10.45,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierTwo,
                'asset_condition' => AssetCondition::UsedMoreThanNineYears,
                'rate' => 10.70,
            ],
            
            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierThree,
                'asset_condition' => AssetCondition::New,
                'rate' => 10.60,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierThree,
                'asset_condition' => AssetCondition::UsedZeroToFourYears,
                'rate' => 10.70,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierThree,
                'asset_condition' => AssetCondition::UsedFiveToNineYears,
                'rate' => 10.95,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierThree,
                'asset_condition' => AssetCondition::UsedMoreThanNineYears,
                'rate' => 11.95,
            ],
            
            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierFour,
                'asset_condition' => AssetCondition::New,
                'rate' => 11.60,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierFour,
                'asset_condition' => AssetCondition::UsedZeroToFourYears,
                'rate' => 12.30,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierFour,
                'asset_condition' => AssetCondition::UsedFiveToNineYears,
                'rate' => 12.79,
            ],

            [
                'category_type' => CategoryType::AssetBacked,
                'equifax_score_range' => EquifaxScoreRange::TierFour,
                'asset_condition' => AssetCondition::UsedMoreThanNineYears,
                'rate' => 12.99,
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
