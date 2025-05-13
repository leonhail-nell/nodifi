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
                'rate' => '6.99',
            ],
            [
                'category' => 'Primary',
                'tier' => 'A',
                'age' => 'Used 0-3 yrs',
                'rate' => '6.99',
            ],
            [
                'category' => 'Primary',
                'tier' => 'A',
                'age' => 'Used 4+ yrs',
                'rate' => '8.59',
            ],

            [
                'category' => 'Primary',
                'tier' => 'B',
                'age' => 'New',
                'rate' => '9.99',
            ],
            [
                'category' => 'Primary',
                'tier' => 'B',
                'age' => 'Used 0-3 yrs',
                'rate' => '9.99',
            ],
            [
                'category' => 'Primary',
                'tier' => 'B',
                'age' => 'Used 4+ yrs',
                'rate' => '10.39',
            ],

            [
                'category' => 'Primary',
                'tier' => 'C',
                'age' => 'New',
                'rate' => '11.99',
            ],
            [
                'category' => 'Primary',
                'tier' => 'C',
                'age' => 'Used 0-3 yrs',
                'rate' => '11.99',
            ],
            [
                'category' => 'Primary',
                'tier' => 'C',
                'age' => 'Used 4+ yrs',
                'rate' => '13.99',
            ],

            [
                'category' => 'Secondary',
                'tier' => 'A',
                'age' => 'New and Demo',
                'rate' => '8.74',
            ],
            [
                'category' => 'Secondary',
                'tier' => 'A',
                'age' => 'Used',
                'rate' => '9.04',
            ],
            [
                'category' => 'Secondary',
                'tier' => 'B',
                'age' => 'New and Demo',
                'rate' => '9.99',
            ],
            [
                'category' => 'Secondary',
                'tier' => 'B',
                'age' => 'Used',
                'rate' => '10.39',
            ],
            [
                'category' => 'Secondary',
                'tier' => 'C',
                'age' => 'New and Demo',
                'rate' => '14.04',
            ],
            [
                'category' => 'Secondary',
                'tier' => 'C',
                'age' => 'Used',
                'rate' => '14.44',
            ],

            [
                'category' => 'Tertiary',
                'tier' => 'A',
                'age' => 'New and Demo',
                'rate' => '11.44',
            ],
            [
                'category' => 'Tertiary',
                'tier' => 'A',
                'age' => 'Used',
                'rate' => '11.44',
            ],
            [
                'category' => 'Tertiary',
                'tier' => 'B',
                'age' => 'New and Demo',
                'rate' => '12.54',
            ],
            [
                'category' => 'Tertiary',
                'tier' => 'B',
                'age' => 'Used',
                'rate' => '12.54',
            ],
            [
                'category' => 'Tertiary',
                'tier' => 'C',
                'age' => 'New and Demo',
                'rate' => '14.04',
            ],
            [
                'category' => 'Tertiary',
                'tier' => 'C',
                'age' => 'Used',
                'rate' => '14.04',
            ],
        ]);
    }
}
