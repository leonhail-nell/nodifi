<?php

namespace Database\Seeders\Quotes;

use App\Quotes\Institutions\Angle\Enums\AgeTerm;
use App\Quotes\Institutions\Angle\Enums\AssetCategory;
use App\Quotes\Models\Rates\AngleBaseRate;
use Illuminate\Database\Seeder;

class AngleBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        AngleBaseRate::query()->delete();
        AngleBaseRate::insert([
            [
                'asset_category' => AssetCategory::MotorVehicleAndPrimaryPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotTen,
                'rate' => 7.99,
            ],
            [
                'asset_category' => AssetCategory::MotorVehicleAndPrimaryPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotFifteen,
                'rate' => 9.75,
            ],
            [
                'asset_category' => AssetCategory::MotorVehicleAndPrimaryPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotTwenty,
                'rate' => 10.75,
            ],
            [
                'asset_category' => AssetCategory::MotorVehicleAndPrimaryPropertyOwner,
                'age' => AgeTerm::AbnUnderTwoYearsEotFifteen,
                'rate' => 12.95,
            ],
            [
                'asset_category' => AssetCategory::MotorVehicleAndPrimaryPropertyOwner,
                'age' => AgeTerm::APlusRate,
                'rate' => 7.49,
            ],
            [
                'asset_category' => AssetCategory::MotorVehicleAndPrimaryPropertyOwner,
                'age' => AgeTerm::ADoublePlus,
                'rate' => 6.99,
            ],
            [
                'asset_category' => AssetCategory::MotorVehicleAndPrimaryPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsNoGst,
                'rate' => 11.95,
            ],

            [
                'asset_category' => AssetCategory::MotorVehicleAndPrimaryNonPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotTen,
                'rate' => 10.05,
            ],
            [
                'asset_category' => AssetCategory::MotorVehicleAndPrimaryNonPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotFifteen,
                'rate' => 11.05,
            ],
            [
                'asset_category' => AssetCategory::MotorVehicleAndPrimaryNonPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotTwenty,
                'rate' => 16.75,
            ],
            [
                'asset_category' => AssetCategory::MotorVehicleAndPrimaryNonPropertyOwner,
                'age' => AgeTerm::AbnUnderTwoYearsEotFifteen,
                'rate' => 16.95,
            ],
            [
                'asset_category' => AssetCategory::MotorVehicleAndPrimaryNonPropertyOwner,
                'age' => AgeTerm::APlusRate,
                'rate' => 8.49,
            ],
            [
                'asset_category' => AssetCategory::MotorVehicleAndPrimaryNonPropertyOwner,
                'age' => AgeTerm::ADoublePlus,
                'rate' => 7.99,
            ],
            [
                'asset_category' => AssetCategory::MotorVehicleAndPrimaryNonPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsNoGst,
                'rate' => 16.95,
            ],

            [
                'asset_category' => AssetCategory::SecondaryPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotTen,
                'rate' => 10.45,
            ],
            [
                'asset_category' => AssetCategory::SecondaryPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotFifteen,
                'rate' => 0,
            ],
            [
                'asset_category' => AssetCategory::SecondaryPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotTwenty,
                'rate' => 0,
            ],
            [
                'asset_category' => AssetCategory::SecondaryPropertyOwner,
                'age' => AgeTerm::AbnUnderTwoYearsEotFifteen,
                'rate' => 12.95,
            ],
            [
                'asset_category' => AssetCategory::SecondaryPropertyOwner,
                'age' => AgeTerm::APlusRate,
                'rate' => 7.49,
            ],
            [
                'asset_category' => AssetCategory::SecondaryPropertyOwner,
                'age' => AgeTerm::ADoublePlus,
                'rate' => 6.99,
            ],
            [
                'asset_category' => AssetCategory::SecondaryPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsNoGst,
                'rate' => 11.95,
            ],

            [
                'asset_category' => AssetCategory::SecondaryNonPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotTen,
                'rate' => 11.25,
            ],
            [
                'asset_category' => AssetCategory::SecondaryNonPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotFifteen,
                'rate' => 0,
            ],
            [
                'asset_category' => AssetCategory::SecondaryNonPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotTwenty,
                'rate' => 0,
            ],
            [
                'asset_category' => AssetCategory::SecondaryNonPropertyOwner,
                'age' => AgeTerm::AbnUnderTwoYearsEotFifteen,
                'rate' => 16.95,
            ],
            [
                'asset_category' => AssetCategory::SecondaryNonPropertyOwner,
                'age' => AgeTerm::APlusRate,
                'rate' => 8.49,
            ],
            [
                'asset_category' => AssetCategory::SecondaryNonPropertyOwner,
                'age' => AgeTerm::ADoublePlus,
                'rate' => 7.99,
            ],
            [
                'asset_category' => AssetCategory::SecondaryNonPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsNoGst,
                'rate' => 16.95,
            ],

            [
                'asset_category' => AssetCategory::TertiaryPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotTen,
                'rate' => 12.95,
            ],
            [
                'asset_category' => AssetCategory::TertiaryPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotFifteen,
                'rate' => 0,
            ],
            [
                'asset_category' => AssetCategory::TertiaryPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotTwenty,
                'rate' => 0,
            ],
            [
                'asset_category' => AssetCategory::TertiaryPropertyOwner,
                'age' => AgeTerm::AbnUnderTwoYearsEotFifteen,
                'rate' => 12.95,
            ],
            [
                'asset_category' => AssetCategory::TertiaryPropertyOwner,
                'age' => AgeTerm::APlusRate,
                'rate' => 0,
            ],
            [
                'asset_category' => AssetCategory::TertiaryPropertyOwner,
                'age' => AgeTerm::ADoublePlus,
                'rate' => 0,
            ],
            [
                'asset_category' => AssetCategory::TertiaryPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsNoGst,
                'rate' => 11.95,
            ],

            [
                'asset_category' => AssetCategory::TertiaryNonPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotTen,
                'rate' => 16.95,
            ],
            [
                'asset_category' => AssetCategory::TertiaryNonPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotFifteen,
                'rate' => 0,
            ],
            [
                'asset_category' => AssetCategory::TertiaryNonPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsEotTwenty,
                'rate' => 0,
            ],
            [
                'asset_category' => AssetCategory::TertiaryNonPropertyOwner,
                'age' => AgeTerm::AbnUnderTwoYearsEotFifteen,
                'rate' => 16.95,
            ],
            [
                'asset_category' => AssetCategory::TertiaryNonPropertyOwner,
                'age' => AgeTerm::APlusRate,
                'rate' => 0,
            ],
            [
                'asset_category' => AssetCategory::TertiaryNonPropertyOwner,
                'age' => AgeTerm::ADoublePlus,
                'rate' => 0,
            ],
            [
                'asset_category' => AssetCategory::TertiaryNonPropertyOwner,
                'age' => AgeTerm::AbnOverTwoYearsNoGst,
                'rate' => 16.95,
            ],
        ]);
    }
}
