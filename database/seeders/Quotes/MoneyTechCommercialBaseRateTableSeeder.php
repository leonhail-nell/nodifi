<?php

namespace Database\Seeders\Quotes;

use App\Quotes\Institutions\MoneyTechCommercial\Enums\AssetType;
use App\Quotes\Models\Rates\MoneyTechCommercialBaseRate;
use Illuminate\Database\Seeder;

class MoneyTechCommercialBaseRateTableSeeder extends Seeder
{
    public function run()
    {
        MoneyTechCommercialBaseRate::query()->delete();
        MoneyTechCommercialBaseRate::insert([
            [
                'asset_type' => AssetType::Primary,
                'has_property' => true,
                'rate' => 8.29,
            ],
            [
                'asset_type' => AssetType::Secondary,
                'has_property' => true,
                'rate' => 8.99,
            ],
            [
                'asset_type' => AssetType::Tertiary,
                'has_property' => true,
                'rate' => 10.09,
            ],

            [
                'asset_type' => AssetType::Primary,
                'has_property' => false,
                'rate' => 9.29,
            ],
            [
                'asset_type' => AssetType::Secondary,
                'has_property' => false,
                'rate' => 8.99,
            ],
            [
                'asset_type' => AssetType::Tertiary,
                'has_property' => false,
                'rate' => 11.99,
            ],
        ]);
    }
}
