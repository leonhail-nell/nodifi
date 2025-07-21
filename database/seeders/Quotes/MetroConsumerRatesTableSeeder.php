<?php

namespace Database\Seeders\Quotes;

use App\Quotes\Institutions\MetroConsumer\Enums\Category;
use App\Quotes\Institutions\MetroConsumer\Enums\VehicleAgeRange;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MetroConsumerRatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('metro_consumer_base_rates')->truncate();
        DB::table('metro_consumer_base_rates')->insert([
            [
                'category' => Category::AssetBackedRates,
                'tier' => 'Tier 1',
                'credit_score' => '500+',
                'age' => VehicleAgeRange::New,
                'rate' => 8.64,
            ],
            [
                'category' => Category::AssetBackedRates,
                'tier' => 'Tier 1',
                'credit_score' => '500+',
                'age' => VehicleAgeRange::ZeroToTwoYears,
                'rate' => 9.04,
            ],
            [
                'category' => Category::AssetBackedRates,
                'tier' => 'Tier 1',
                'credit_score' => '500+',
                'age' => VehicleAgeRange::ThreeToFiveYears,
                'rate' => 9.54,
            ],
            [
                'category' => Category::AssetBackedRates,
                'tier' => 'Tier 1',
                'credit_score' => '500+',
                'age' => VehicleAgeRange::SixPlusYears,
                'rate' => 10.84,
            ],

            [
                'category' => Category::NonAssetBackedRates,
                'tier' => 'Tier 1',
                'credit_score' => '750+',
                'age' => VehicleAgeRange::New,
                'rate' => 9.64,
            ],
            [
                'category' => Category::NonAssetBackedRates,
                'tier' => 'Tier 1',
                'credit_score' => '750+',
                'age' => VehicleAgeRange::ZeroToTwoYears,
                'rate' => 10.04,
            ],
            [
                'category' => Category::NonAssetBackedRates,
                'tier' => 'Tier 1',
                'credit_score' => '750+',
                'age' => VehicleAgeRange::ThreeToFiveYears,
                'rate' => 10.54,
            ],
            [
                'category' => Category::NonAssetBackedRates,
                'tier' => 'Tier 1',
                'credit_score' => '750+',
                'age' => VehicleAgeRange::SixPlusYears,
                'rate' => 11.34,
            ],

            [
                'category' => Category::NonAssetBackedRates,
                'tier' => 'Tier 2',
                'credit_score' => '600-750',
                'age' => VehicleAgeRange::New,
                'rate' => 10.54,
            ],
            [
                'category' => Category::NonAssetBackedRates,
                'tier' => 'Tier 2',
                'credit_score' => '600-750',
                'age' => VehicleAgeRange::ZeroToTwoYears,
                'rate' => 10.94,
            ],
            [
                'category' => Category::NonAssetBackedRates,
                'tier' => 'Tier 2',
                'credit_score' => '600-750',
                'age' => VehicleAgeRange::ThreeToFiveYears,
                'rate' => 11.44,
            ],
            [
                'category' => Category::NonAssetBackedRates,
                'tier' => 'Tier 2',
                'credit_score' => '600-750',
                'age' => VehicleAgeRange::SixPlusYears,
                'rate' => 12.24,
            ],

            [
                'category' => Category::NonAssetBackedRates,
                'tier' => 'Tier 3',
                'credit_score' => '500-600',
                'age' => VehicleAgeRange::New,
                'rate' => 12.44,
            ],
            [
                'category' => Category::NonAssetBackedRates,
                'tier' => 'Tier 3',
                'credit_score' => '500-600',
                'age' => VehicleAgeRange::ZeroToTwoYears,
                'rate' => 12.94,
            ],
            [
                'category' => Category::NonAssetBackedRates,
                'tier' => 'Tier 3',
                'credit_score' => '500-600',
                'age' => VehicleAgeRange::ThreeToFiveYears,
                'rate' => 13.54,
            ],
            [
                'category' => Category::NonAssetBackedRates,
                'tier' => 'Tier 3',
                'credit_score' => '500-600',
                'age' => VehicleAgeRange::SixPlusYears,
                'rate' => 14.14,
            ],
        ]);
    }
}
