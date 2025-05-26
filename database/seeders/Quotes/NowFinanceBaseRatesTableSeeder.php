<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NowFinanceBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('now_finance_base_rates')->truncate();
        DB::connection('quotes')->table('now_finance_base_rates')->insert([
            [
                'tier' => 'Premium',
                'vehicle_age' => 'New',
                'rate' => '9.79',
            ],
            [
                'tier' => 'Premium',
                'vehicle_age' => '<2 Years',
                'rate' => '0',
            ],
            [
                'tier' => 'Premium',
                'vehicle_age' => '2-4 Years',
                'rate' => '0',
            ],
            [
                'tier' => 'Premium',
                'vehicle_age' => '5+ Years',
                'rate' => '0',
            ],

            [
                'tier' => 'Tier 1',
                'vehicle_age' => 'New',
                'rate' => '9.89',
            ],
            [
                'tier' => 'Tier 1',
                'vehicle_age' => '<2 Years',
                'rate' => '9.89',
            ],
            [
                'tier' => 'Tier 1',
                'vehicle_age' => '2-4 Years',
                'rate' => '10.99',
            ],
            [
                'tier' => 'Tier 1',
                'vehicle_age' => '5+ Years',
                'rate' => '11.99',
            ],

            [
                'tier' => 'Tier 2',
                'vehicle_age' => 'New',
                'rate' => '11.59',
            ],
            [
                'tier' => 'Tier 2',
                'vehicle_age' => '<2 Years',
                'rate' => '11.59',
            ],
            [
                'tier' => 'Tier 2',
                'vehicle_age' => '2-4 Years',
                'rate' => '11.79',
            ],
            [
                'tier' => 'Tier 2',
                'vehicle_age' => '5+ Years',
                'rate' => '12.99',
            ],

            [
                'tier' => 'Tier 3',
                'vehicle_age' => 'New',
                'rate' => '12.99',
            ],
            [
                'tier' => 'Tier 3',
                'vehicle_age' => '<2 Years',
                'rate' => '12.99',
            ],
            [
                'tier' => 'Tier 3',
                'vehicle_age' => '2-4 Years',
                'rate' => '13.99',
            ],
            [
                'tier' => 'Tier 3',
                'vehicle_age' => '5+ Years',
                'rate' => '15.59',
            ],

            [
                'tier' => 'Tier 4',
                'vehicle_age' => 'New',
                'rate' => '15.75',
            ],
            [
                'tier' => 'Tier 4',
                'vehicle_age' => '<2 Years',
                'rate' => '15.75',
            ],
            [
                'tier' => 'Tier 4',
                'vehicle_age' => '2-4 Years',
                'rate' => '15.75',
            ],
            [
                'tier' => 'Tier 4',
                'vehicle_age' => '5+ Years',
                'rate' => '15.75',
            ],
        ]);
    }
}
