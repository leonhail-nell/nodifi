<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LibertyCommercialBaseRateTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('liberty_commercial_base_rates')->truncate();
        DB::connection('quotes')->table('liberty_commercial_base_rates')->insert([
            [
                'tier' => 'AAA',
                'max_ltv' => 120,
                'age' => 'New',
                'rate' => 4.09,
            ],
            [
                'tier' => 'AAA',
                'max_ltv' => 120,
                'age' => 'Used 0-4',
                'rate' => 5.09,
            ],
            [
                'tier' => 'AAA',
                'max_ltv' => 120,
                'age' => 'Used 5-9',
                'rate' => 5.59,
            ],
            [
                'tier' => 'AAA',
                'max_ltv' => 120,
                'age' => 'Used 10+',
                'rate' => 6.09,
            ],

            [
                'tier' => 'AA',
                'max_ltv' => 150,
                'age' => 'New',
                'rate' => 5.09,
            ],
            [
                'tier' => 'AA',
                'max_ltv' => 150,
                'age' => 'Used 0-4',
                'rate' => 5.59,
            ],
            [
                'tier' => 'AA',
                'max_ltv' => 150,
                'age' => 'Used 5-9',
                'rate' => 6.09,
            ],
            [
                'tier' => 'AA',
                'max_ltv' => 150,
                'age' => 'Used 10+',
                'rate' => 6.59,
            ],

            [
                'tier' => 'A (homeowner)',
                'max_ltv' => 150,
                'age' => 'New',
                'rate' => 6.49,
            ],
            [
                'tier' => 'A (homeowner)',
                'max_ltv' => 150,
                'age' => 'Used 0-4',
                'rate' => 7.49,
            ],
            [
                'tier' => 'A (homeowner)',
                'max_ltv' => 150,
                'age' => 'Used 5-9',
                'rate' => 8.49,
            ],
            [
                'tier' => 'A (homeowner)',
                'max_ltv' => 150,
                'age' => 'Used 10+',
                'rate' => 8.99,
            ],

            [
                'tier' => 'A (renter)',
                'max_ltv' => 100,
                'age' => 'New',
                'rate' => 6.49,
            ],
            [
                'tier' => 'A (renter)',
                'max_ltv' => 100,
                'age' => 'Used 0-4',
                'rate' => 7.49,
            ],
            [
                'tier' => 'A (renter)',
                'max_ltv' => 100,
                'age' => 'Used 5-9',
                'rate' => 8.49,
            ],
            [
                'tier' => 'A (renter)',
                'max_ltv' => 100,
                'age' => 'Used 10+',
                'rate' => 8.99,
            ],

            [
                'tier' => 'B (homeowner)',
                'max_ltv' => 120,
                'age' => 'New',
                'rate' => 11.49,
            ],
            [
                'tier' => 'B (homeowner)',
                'max_ltv' => 120,
                'age' => 'Used 0-4',
                'rate' => 11.99,
            ],
            [
                'tier' => 'B (homeowner)',
                'max_ltv' => 120,
                'age' => 'Used 5-9',
                'rate' => 12.49,
            ],
            [
                'tier' => 'B (homeowner)',
                'max_ltv' => 120,
                'age' => 'Used 10+',
                'rate' => 12.99,
            ],

            [
                'tier' => 'B (renter)',
                'max_ltv' => 90,
                'age' => 'New',
                'rate' => 11.49,
            ],
            [
                'tier' => 'B (renter)',
                'max_ltv' => 90,
                'age' => 'Used 0-4',
                'rate' => 11.99,
            ],
            [
                'tier' => 'B (renter)',
                'max_ltv' => 90,
                'age' => 'Used 5-9',
                'rate' => 12.49,
            ],
            [
                'tier' => 'B (renter)',
                'max_ltv' => 90,
                'age' => 'Used 10+',
                'rate' => 12.99,
            ],

            [
                'tier' => 'C (homeowner)',
                'max_ltv' => 100,
                'age' => 'New',
                'rate' => 15.49,
            ],
            [
                'tier' => 'C (homeowner)',
                'max_ltv' => 100,
                'age' => 'Used 0-4',
                'rate' => 15.99,
            ],
            [
                'tier' => 'C (homeowner)',
                'max_ltv' => 100,
                'age' => 'Used 5-9',
                'rate' => 16.49,
            ],
            [
                'tier' => 'C (homeowner)',
                'max_ltv' => 100,
                'age' => 'Used 10+',
                'rate' => 16.99,
            ],

            [
                'tier' => 'C (renter)',
                'max_ltv' => 80,
                'age' => 'New',
                'rate' => 15.49,
            ],
            [
                'tier' => 'C (renter)',
                'max_ltv' => 80,
                'age' => 'Used 0-4',
                'rate' => 15.99,
            ],
            [
                'tier' => 'C (renter)',
                'max_ltv' => 80,
                'age' => 'Used 5-9',
                'rate' => 16.49,
            ],
            [
                'tier' => 'C (renter)',
                'max_ltv' => 80,
                'age' => 'Used 10+',
                'rate' => 16.99,
            ],

            [
                'tier' => 'AA (Startup)',
                'max_ltv' => 150,
                'age' => 'New',
                'rate' => 5.09,
            ],
            [
                'tier' => 'AA (Startup)',
                'max_ltv' => 150,
                'age' => 'Used 0-4',
                'rate' => 5.59,
            ],
            [
                'tier' => 'AA (Startup)',
                'max_ltv' => 150,
                'age' => 'Used 5-9',
                'rate' => 6.09,
            ],
            [
                'tier' => 'AA (Startup)',
                'max_ltv' => 150,
                'age' => 'Used 10+',
                'rate' => 6.59,
            ],

            [
                'tier' => 'A (Startup)',
                'max_ltv' => 150,
                'age' => 'New',
                'rate' => 6.49,
            ],
            [
                'tier' => 'A (Startup)',
                'max_ltv' => 150,
                'age' => 'Used 0-4',
                'rate' => 7.49,
            ],
            [
                'tier' => 'A (Startup)',
                'max_ltv' => 150,
                'age' => 'Used 5-9',
                'rate' => 8.49,
            ],
            [
                'tier' => 'A (Startup)',
                'max_ltv' => 150,
                'age' => 'Used 10+',
                'rate' => 8.99,
            ],
        ]);
    }
}
