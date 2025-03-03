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
                'rate' => '10.29',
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
                'rate' => '10.79',
            ],
            [
                'tier' => 'Tier 1',
                'vehicle_age' => '<2 Years',
                'rate' => '10.79',
            ],
            [
                'tier' => 'Tier 1',
                'vehicle_age' => '2-4 Years',
                'rate' => '11.49',
            ],
            [
                'tier' => 'Tier 1',
                'vehicle_age' => '5+ Years',
                'rate' => '12.69',
            ],

            [
                'tier' => 'Tier 2',
                'vehicle_age' => 'New',
                'rate' => '12.09',
            ],
            [
                'tier' => 'Tier 2',
                'vehicle_age' => '<2 Years',
                'rate' => '12.09',
            ],
            [
                'tier' => 'Tier 2',
                'vehicle_age' => '2-4 Years',
                'rate' => '12.49',
            ],
            [
                'tier' => 'Tier 2',
                'vehicle_age' => '5+ Years',
                'rate' => '13.49',
            ],

            [
                'tier' => 'Tier 3',
                'vehicle_age' => 'New',
                'rate' => '13.79',
            ],
            [
                'tier' => 'Tier 3',
                'vehicle_age' => '<2 Years',
                'rate' => '13.79',
            ],
            [
                'tier' => 'Tier 3',
                'vehicle_age' => '2-4 Years',
                'rate' => '14.69',
            ],
            [
                'tier' => 'Tier 3',
                'vehicle_age' => '5+ Years',
                'rate' => '15.99',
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
