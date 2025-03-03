<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PepperBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('pepper_base_rates')->truncate();

        DB::connection('quotes')->table('pepper_base_rates')->insert([
            [
                'category' => 'Primary',
                'tier' => 'A',
                'age' => 'New',
                'rate' => '7.49',
            ],
            [
                'category' => 'Primary',
                'tier' => 'A',
                'age' => 'Used 0-3 yrs',
                'rate' => '7.49',
            ],
            [
                'category' => 'Primary',
                'tier' => 'A',
                'age' => 'Used 4+ yrs',
                'rate' => '8.99',
            ],

            [
                'category' => 'Primary',
                'tier' => 'B',
                'age' => 'New',
                'rate' => '10.64',
            ],
            [
                'category' => 'Primary',
                'tier' => 'B',
                'age' => 'Used 0-3 yrs',
                'rate' => '10.64',
            ],
            [
                'category' => 'Primary',
                'tier' => 'B',
                'age' => 'Used 4+ yrs',
                'rate' => '11.84',
            ],

            [
                'category' => 'Primary',
                'tier' => 'C',
                'age' => 'New',
                'rate' => '12.44',
            ],
            [
                'category' => 'Primary',
                'tier' => 'C',
                'age' => 'Used 0-3 yrs',
                'rate' => '12.44',
            ],
            [
                'category' => 'Primary',
                'tier' => 'C',
                'age' => 'Used 4+ yrs',
                'rate' => '14.24',
            ],

            [
                'category' => 'Secondary & Tertiary',
                'tier' => 'A',
                'age' => 'New and Demo',
                'rate' => '11.44',
            ],
            [
                'category' => 'Secondary & Tertiary',
                'tier' => 'A',
                'age' => 'Used',
                'rate' => '11.44',
            ],
            [
                'category' => 'Secondary & Tertiary',
                'tier' => 'B',
                'age' => 'New and Demo',
                'rate' => '12.54',
            ],
            [
                'category' => 'Secondary & Tertiary',
                'tier' => 'B',
                'age' => 'Used',
                'rate' => '12.54',
            ],
            [
                'category' => 'Secondary & Tertiary',
                'tier' => 'C',
                'age' => 'New and Demo',
                'rate' => '14.04',
            ],
            [
                'category' => 'Secondary & Tertiary',
                'tier' => 'C',
                'age' => 'Used',
                'rate' => '14.04',
            ],
        ]);
    }
}
