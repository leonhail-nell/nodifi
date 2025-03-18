<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResimacBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('resimac_base_rates')->truncate();
        DB::connection('quotes')->table('resimac_base_rates')->insert([
            [
                'category' => 'Motor Vehicle',
                'loan_size' => '$5 - $250k',
                'rate' => 7.48,
            ],
            [
                'category' => 'Motor Vehicle Over 3 Years',
                'loan_size' => '$5 - $250k',
                'rate' => 7.99,
            ],
            [
                'category' => 'Primary Assets',
                'loan_size' => '$5 - $250k',
                'rate' => 8.49,
            ],
            [
                'category' => 'Primary Assets Over 3 Years',
                'loan_size' => '$5 - $250k',
                'rate' => 9.24,
            ],
            [
                'category' => 'Secondary Assets',
                'loan_size' => '$5 - $250k',
                'rate' => 11.89,
            ],
            [
                'category' => 'Tertiary Assets',
                'loan_size' => '$5k - $125k',
                'rate' => 13.59,
            ],
        ]);
    }
}
