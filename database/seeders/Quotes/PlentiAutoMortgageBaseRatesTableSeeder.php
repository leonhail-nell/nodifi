<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlentiAutoMortgageBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('plenti_auto_mortgage_base_rates')->truncate();
        DB::connection('quotes')->table('plenti_auto_mortgage_base_rates')->insert([
            [
                'tier' => 'Tier 1',
                'vehicle_age' => 'New to 3 years',
                'rate' => '6.99',
                'category' => 'asset backed rates',
            ],
            [
                'tier' => 'Tier 1',
                'vehicle_age' => '4 to 12 years',
                'rate' => '8.29',
                'category' => 'asset backed rates',
            ],
            [
                'tier' => 'Tier 1',
                'vehicle_age' => '13 to 17 years',
                'rate' => '10.29',
                'category' => 'asset backed rates',
            ],

            [
                'tier' => 'Tier 1',
                'vehicle_age' => 'New to 3 years',
                'rate' => '8.29',
                'category' => 'non asset backed rates',
            ],
            [
                'tier' => 'Tier 1',
                'vehicle_age' => '4 to 12 years',
                'rate' => '9.49',
                'category' => 'non asset backed rates',
            ],
            [
                'tier' => 'Tier 1',
                'vehicle_age' => '13 to 17 years',
                'rate' => '11.49',
                'category' => 'non asset backed rates',
            ],

            [
                'tier' => 'Tier 2',
                'vehicle_age' => 'New to 3 years',
                'rate' => '8.79',
                'category' => 'non asset backed rates',
            ],
            [
                'tier' => 'Tier 2',
                'vehicle_age' => '4 to 12 years',
                'rate' => '9.99',
                'category' => 'non asset backed rates',
            ],
            [
                'tier' => 'Tier 2',
                'vehicle_age' => '13 to 17 years',
                'rate' => '11.99',
                'category' => 'non asset backed rates',
            ],

            [
                'tier' => 'Tier 3',
                'vehicle_age' => 'New to 3 years',
                'rate' => '9.29',
                'category' => 'non asset backed rates',
            ],
            [
                'tier' => 'Tier 3',
                'vehicle_age' => '4 to 12 years',
                'rate' => '10.49',
                'category' => 'non asset backed rates',
            ],
            [
                'tier' => 'Tier 3',
                'vehicle_age' => '13 to 17 years',
                'rate' => '12.49',
                'category' => 'non asset backed rates',
            ],
        ]);
    }
}
