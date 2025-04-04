<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LibertyCommercialMaxNafFeeTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('liberty_commercial_max_naf_fees')->truncate();
        DB::connection('quotes')->table('liberty_commercial_max_naf_fees')->insert([
            [
                'tier' => 'AAA',
                'loan_size' => 100000,
                'age' => '60 months',
                'rate' => 165,
            ],
            [
                'tier' => 'AAA',
                'loan_size' => 100000,
                'age' => '48 months',
                'rate' => 100,
            ],
            [
                'tier' => 'AAA',
                'loan_size' => 100000,
                'age' => '36 months',
                'rate' => 75,
            ],
            [
                'tier' => 'AAA',
                'loan_size' => 100000,
                'age' => '24 months',
                'rate' => 50,
            ],

            [
                'tier' => 'AA',
                'loan_size' => 100000,
                'age' => '60 months',
                'rate' => 165,
            ],
            [
                'tier' => 'AA',
                'loan_size' => 100000,
                'age' => '48 months',
                'rate' => 100,
            ],
            [
                'tier' => 'AA',
                'loan_size' => 100000,
                'age' => '36 months',
                'rate' => 75,
            ],
            [
                'tier' => 'AA',
                'loan_size' => 100000,
                'age' => '24 months',
                'rate' => 50,
            ],

            [
                'tier' => 'A (homeowner)',
                'loan_size' => 80000,
                'age' => '60 months',
                'rate' => 135,
            ],
            [
                'tier' => 'A (homeowner)',
                'loan_size' => 80000,
                'age' => '48 months',
                'rate' => 100,
            ],
            [
                'tier' => 'A (homeowner)',
                'loan_size' => 80000,
                'age' => '36 months',
                'rate' => 75,
            ],
            [
                'tier' => 'A (homeowner)',
                'loan_size' => 80000,
                'age' => '24 months',
                'rate' => 50,
            ],

            [
                'tier' => 'A (renter)',
                'loan_size' => 80000,
                'age' => '60 months',
                'rate' => 135,
            ],
            [
                'tier' => 'A (renter)',
                'loan_size' => 80000,
                'age' => '48 months',
                'rate' => 100,
            ],
            [
                'tier' => 'A (renter)',
                'loan_size' => 80000,
                'age' => '36 months',
                'rate' => 75,
            ],
            [
                'tier' => 'A (renter)',
                'loan_size' => 80000,
                'age' => '24 months',
                'rate' => 25,
            ],

            [
                'tier' => 'B (homeowner)',
                'loan_size' => 50000,
                'age' => '60 months',
                'rate' => 135,
            ],
            [
                'tier' => 'B (homeowner)',
                'loan_size' => 50000,
                'age' => '48 months',
                'rate' => 100,
            ],
            [
                'tier' => 'B (homeowner)',
                'loan_size' => 50000,
                'age' => '36 months',
                'rate' => 75,
            ],
            [
                'tier' => 'B (homeowner)',
                'loan_size' => 50000,
                'age' => '24 months',
                'rate' => 25,
            ],

            [
                'tier' => 'B (renter)',
                'loan_size' => 50000,
                'age' => '60 months',
                'rate' => 135,
            ],
            [
                'tier' => 'B (renter)',
                'loan_size' => 50000,
                'age' => '48 months',
                'rate' => 100,
            ],
            [
                'tier' => 'B (renter)',
                'loan_size' => 50000,
                'age' => '36 months',
                'rate' => 75,
            ],
            [
                'tier' => 'B (renter)',
                'loan_size' => 50000,
                'age' => '24 months',
                'rate' => 25,
            ],

            [
                'tier' => 'C (homeowner)',
                'loan_size' => 50000,
                'age' => '60 months',
                'rate' => 100,
            ],
            [
                'tier' => 'C (homeowner)',
                'loan_size' => 50000,
                'age' => '48 months',
                'rate' => 75,
            ],
            [
                'tier' => 'C (homeowner)',
                'loan_size' => 50000,
                'age' => '36 months',
                'rate' => 50,
            ],
            [
                'tier' => 'C (homeowner)',
                'loan_size' => 50000,
                'age' => '24 months',
                'rate' => 25,
            ],

            [
                'tier' => 'C (renter)',
                'loan_size' => 35000,
                'age' => '60 months',
                'rate' => 100,
            ],
            [
                'tier' => 'C (renter)',
                'loan_size' => 35000,
                'age' => '48 months',
                'rate' => 75,
            ],
            [
                'tier' => 'C (renter)',
                'loan_size' => 35000,
                'age' => '36 months',
                'rate' => 50,
            ],
            [
                'tier' => 'C (renter)',
                'loan_size' => 35000,
                'age' => '24 months',
                'rate' => 25,
            ],

            [
                'tier' => 'AA (Startup)',
                'loan_size' => 100000,
                'age' => '60 months',
                'rate' => 165,
            ],
            [
                'tier' => 'AA (Startup)',
                'loan_size' => 100000,
                'age' => '48 months',
                'rate' => 100,
            ],
            [
                'tier' => 'AA (Startup)',
                'loan_size' => 100000,
                'age' => '36 months',
                'rate' => 75,
            ],
            [
                'tier' => 'AA (Startup)',
                'loan_size' => 100000,
                'age' => '24 months',
                'rate' => 50,
            ],

            [
                'tier' => 'A (Startup)',
                'loan_size' => 35000,
                'age' => '60 months',
                'rate' => 135,
            ],
            [
                'tier' => 'A (Startup)',
                'loan_size' => 35000,
                'age' => '48 months',
                'rate' => 100,
            ],
            [
                'tier' => 'A (Startup)',
                'loan_size' => 35000,
                'age' => '36 months',
                'rate' => 75,
            ],
            [
                'tier' => 'A (Startup)',
                'loan_size' => 35000,
                'age' => '24 months',
                'rate' => 50,
            ],
        ]);
    }
}
