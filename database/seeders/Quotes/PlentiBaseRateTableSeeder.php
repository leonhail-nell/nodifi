<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlentiBaseRateTableSeeder extends Seeder
{
    public function run()
    {
        // Loan Size Table
        DB::connection('quotes')->table('plenti_base_rates')->truncate();
        DB::connection('quotes')->table('plenti_base_rates')->insert([
            // * Commercial Asset
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '0 - 1 Years',
                'rate' => '7.24',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '2 - 3 Years',
                'rate' => '8.04',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '4 - 7 Years',
                'rate' => '8.34',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '8 - 12 Years',
                'rate' => '9.24',
                'asset_type' => 'Commercial Asset',
            ],

            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 2',
                'vehicle_age' => '0 - 1 Years',
                'rate' => '8.04',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 2',
                'vehicle_age' => '2 - 3 Years',
                'rate' => '8.34',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 2',
                'vehicle_age' => '4 - 7 Years',
                'rate' => '9.24',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 2',
                'vehicle_age' => '8 - 12 Years',
                'rate' => '10.04',
                'asset_type' => 'Commercial Asset',
            ],

            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 3',
                'vehicle_age' => '0 - 1 Years',
                'rate' => '8.99',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 3',
                'vehicle_age' => '2 - 3 Years',
                'rate' => '9.55',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 3',
                'vehicle_age' => '4 - 7 Years',
                'rate' => '10.05',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 3',
                'vehicle_age' => '8 - 12 Years',
                'rate' => '10.55',
                'asset_type' => 'Commercial Asset',
            ],

            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '0 - 1 Years',
                'rate' => '8.24',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '2 - 3 Years',
                'rate' => '8.54',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '4 - 7 Years',
                'rate' => '8.99',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '8 - 12 Years',
                'rate' => '9.29',
                'asset_type' => 'Commercial Asset',
            ],

            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 2',
                'vehicle_age' => '0 - 1 Years',
                'rate' => '8.94',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 2',
                'vehicle_age' => '2 - 3 Years',
                'rate' => '9.20',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 2',
                'vehicle_age' => '4 - 7 Years',
                'rate' => '9.70',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 2',
                'vehicle_age' => '8 - 12 Years',
                'rate' => '10.29',
                'asset_type' => 'Commercial Asset',
            ],

            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 3',
                'vehicle_age' => '0 - 1 Years',
                'rate' => '13.24',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 3',
                'vehicle_age' => '2 - 3 Years',
                'rate' => '13.74',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 3',
                'vehicle_age' => '4 - 7 Years',
                'rate' => '13.84',
                'asset_type' => 'Commercial Asset',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 3',
                'vehicle_age' => '8 - 12 Years',
                'rate' => '14.24',
                'asset_type' => 'Commercial Asset',
            ],

            // * Consumer Asset
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => 'New',
                'rate' => '9.59',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '0 - 1 Years',
                'rate' => '9.79',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '2 - 3 Years',
                'rate' => '9.79',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '4 - 7 Years',
                'rate' => '10.69',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '8 - 12 Years',
                'rate' => '11.39',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '13 - 17 Years',
                'rate' => '13.74',
                'asset_type' => 'Motor Vehicle',
            ],

            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => 'New',
                'rate' => '10.29',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '0 - 1 Years',
                'rate' => '10.49',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '2 - 3 Years',
                'rate' => '10.49',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '4 - 7 Years',
                'rate' => '11.99',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '8 - 12 Years',
                'rate' => '13.39',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 1',
                'vehicle_age' => '13 - 17 Years',
                'rate' => '15.44',
                'asset_type' => 'Motor Vehicle',
            ],

            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 2',
                'vehicle_age' => 'New',
                'rate' => '11.29',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 2',
                'vehicle_age' => '0 - 1 Years',
                'rate' => '11.49',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 2',
                'vehicle_age' => '2 - 3 Years',
                'rate' => '11.49',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 2',
                'vehicle_age' => '4 - 7 Years',
                'rate' => '12.99',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 2',
                'vehicle_age' => '8 - 12 Years',
                'rate' => '14.39',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 2',
                'vehicle_age' => '13 - 17 Years',
                'rate' => '15.74',
                'asset_type' => 'Motor Vehicle',
            ],

            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 3',
                'vehicle_age' => 'New',
                'rate' => '12.39',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 3',
                'vehicle_age' => '0 - 1 Years',
                'rate' => '12.59',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 3',
                'vehicle_age' => '2 - 3 Years',
                'rate' => '12.59',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 3',
                'vehicle_age' => '4 - 7 Years',
                'rate' => '14.09',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 3',
                'vehicle_age' => '8 - 12 Years',
                'rate' => '15.39',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'category' => 'non asset backed rates',
                'tier' => 'Tier 3',
                'vehicle_age' => '13 - 17 Years',
                'rate' => '16.44',
                'asset_type' => 'Motor Vehicle',
            ],
        ]);
    }
}
