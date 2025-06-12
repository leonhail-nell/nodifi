<?php

namespace Database\Seeders\Quotes;

use App\Quotes\Institutions\AzoraCommercial\Enums\AgeRange;
use App\Quotes\Institutions\AzoraCommercial\Enums\AssetType;
use App\Quotes\Institutions\AzoraCommercial\Enums\ResidenceType;
use App\Quotes\Models\Rates\AzoraBaseRate;
use Illuminate\Database\Seeder;

class AzoraBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        AzoraBaseRate::truncate();
        AzoraBaseRate::insert([
            [
                'asset_type' => AssetType::MotorVehicles,
                'residence_type' => ResidenceType::Homeowner,
                'age_range' => AgeRange::ZeroToTenYears,
                'rate' => 8.80,
            ],
            [
                'asset_type' => AssetType::MotorVehicles,
                'residence_type' => ResidenceType::Homeowner,
                'age_range' => AgeRange::TenToFifteenYears,
                'rate' => 9.80,
            ],
            [
                'asset_type' => AssetType::MotorVehicles,
                'residence_type' => ResidenceType::Homeowner,
                'age_range' => AgeRange::FifteenToTwentyYears,
                'rate' => 10.80,
            ],
            [
                'asset_type' => AssetType::MotorVehicles,
                'residence_type' => ResidenceType::Homeowner,
                'age_range' => AgeRange::TwentyPlusYears,
                'rate' => 13.30,
            ],
            [
                'asset_type' => AssetType::MotorVehicles,
                'residence_type' => ResidenceType::NonHomeowner,
                'age_range' => AgeRange::ZeroToTenYears,
                'rate' => 10.55,
            ],
            [
                'asset_type' => AssetType::MotorVehicles,
                'residence_type' => ResidenceType::NonHomeowner,
                'age_range' => AgeRange::TenToFifteenYears,
                'rate' => 11.55,
            ],
            [
                'asset_type' => AssetType::MotorVehicles,
                'residence_type' => ResidenceType::NonHomeowner,
                'age_range' => AgeRange::FifteenToTwentyYears,
                'rate' => 12.55,
            ],
            [
                'asset_type' => AssetType::MotorVehicles,
                'residence_type' => ResidenceType::NonHomeowner,
                'age_range' => AgeRange::TwentyPlusYears,
                'rate' => 15.05,
            ],
            [
                'asset_type' => AssetType::AAssets,
                'residence_type' => ResidenceType::Homeowner,
                'age_range' => AgeRange::ZeroToTenYears,
                'rate' => 8.99,
            ],
            [
                'asset_type' => AssetType::AAssets,
                'residence_type' => ResidenceType::Homeowner,
                'age_range' => AgeRange::TenToFifteenYears,
                'rate' => 9.99,
            ],
            [
                'asset_type' => AssetType::AAssets,
                'residence_type' => ResidenceType::Homeowner,
                'age_range' => AgeRange::FifteenToTwentyYears,
                'rate' => 10.99,
            ],
            [
                'asset_type' => AssetType::AAssets,
                'residence_type' => ResidenceType::Homeowner,
                'age_range' => AgeRange::TwentyPlusYears,
                'rate' => 13.49,
            ],
            [
                'asset_type' => AssetType::AAssets,
                'residence_type' => ResidenceType::NonHomeowner,
                'age_range' => AgeRange::ZeroToTenYears,
                'rate' => 10.74,
            ],
            [
                'asset_type' => AssetType::AAssets,
                'residence_type' => ResidenceType::NonHomeowner,
                'age_range' => AgeRange::TenToFifteenYears,
                'rate' => 11.74,
            ],
            [
                'asset_type' => AssetType::AAssets,
                'residence_type' => ResidenceType::NonHomeowner,
                'age_range' => AgeRange::FifteenToTwentyYears,
                'rate' => 12.74,
            ],
            [
                'asset_type' => AssetType::AAssets,
                'residence_type' => ResidenceType::NonHomeowner,
                'age_range' => AgeRange::TwentyPlusYears,
                'rate' => 15.24,
            ],
            [
                'asset_type' => AssetType::BAssets,
                'residence_type' => ResidenceType::Homeowner,
                'age_range' => AgeRange::ZeroToTenYears,
                'rate' => 9.99,
            ],
            [
                'asset_type' => AssetType::BAssets,
                'residence_type' => ResidenceType::Homeowner,
                'age_range' => AgeRange::TenToFifteenYears,
                'rate' => 10.99,
            ],
            [
                'asset_type' => AssetType::BAssets,
                'residence_type' => ResidenceType::Homeowner,
                'age_range' => AgeRange::FifteenToTwentyYears,
                'rate' => 11.99,
            ],
            [
                'asset_type' => AssetType::BAssets,
                'residence_type' => ResidenceType::Homeowner,
                'age_range' => AgeRange::TwentyPlusYears,
                'rate' => 14.49,
            ],
            [
                'asset_type' => AssetType::BAssets,
                'residence_type' => ResidenceType::NonHomeowner,
                'age_range' => AgeRange::ZeroToTenYears,
                'rate' => 11.74,
            ],
            [
                'asset_type' => AssetType::BAssets,
                'residence_type' => ResidenceType::NonHomeowner,
                'age_range' => AgeRange::TenToFifteenYears,
                'rate' => 12.74,
            ],
            [
                'asset_type' => AssetType::BAssets,
                'residence_type' => ResidenceType::NonHomeowner,
                'age_range' => AgeRange::FifteenToTwentyYears,
                'rate' => 13.74,
            ],
            [
                'asset_type' => AssetType::BAssets,
                'residence_type' => ResidenceType::NonHomeowner,
                'age_range' => AgeRange::TwentyPlusYears,
                'rate' => 16.24,
            ],
            [
                'asset_type' => AssetType::Accelerate,
                'residence_type' => ResidenceType::Homeowner,
                'age_range' => AgeRange::AllAges,
                'rate' => 12.95,
            ],
            [
                'asset_type' => AssetType::Accelerate,
                'residence_type' => ResidenceType::NonHomeowner,
                'age_range' => AgeRange::AllAges,
                'rate' => 14.95,
            ],
        ]);
    }
}
