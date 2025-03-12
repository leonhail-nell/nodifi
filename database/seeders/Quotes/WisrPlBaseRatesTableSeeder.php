<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WisrPlBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('wisrpl_base_rates')->truncate();
        DB::table('wisrpl_base_rates')->insert([
            [
                'comprehensive' => '1050',
                'credit_score' => 'PLUS',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 8.94,
                'max_naf' => 65000,
            ],
            [
                'comprehensive' => '1000',
                'credit_score' => '1049',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 9.49,
                'max_naf' => 65000,
            ],
            [
                'comprehensive' => '985',
                'credit_score' => '999',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 10.29,
                'max_naf' => 65000,
            ],
            [
                'comprehensive' => '920',
                'credit_score' => '984',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 11.14,
                'max_naf' => 65000,
            ],
            [
                'comprehensive' => '880',
                'credit_score' => '919',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 11.14,
                'max_naf' => 65000,
            ],
            [
                'comprehensive' => '835',
                'credit_score' => '879',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 11.84,
                'max_naf' => 65000,
            ],
            [
                'comprehensive' => '800',
                'credit_score' => '834',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 12.44,
                'max_naf' => 65000,
            ],
            [
                'comprehensive' => '765',
                'credit_score' => '799',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 13.24,
                'max_naf' => 65000,
            ],
            [
                'comprehensive' => '730',
                'credit_score' => '764',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 13.94,
                'max_naf' => 65000,
            ],
            [
                'comprehensive' => '706',
                'credit_score' => '729',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 14.94,
                'max_naf' => 60000,
            ],
            [
                'comprehensive' => '685',
                'credit_score' => '705',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 15.64,
                'max_naf' => 60000,
            ],
            [
                'comprehensive' => '640',
                'credit_score' => '684',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 16.44,
                'max_naf' => 60000,
            ],
            [
                'comprehensive' => '611',
                'credit_score' => '639',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 17.94,
                'max_naf' => 45000,
            ],
            [
                'comprehensive' => '590',
                'credit_score' => '610',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 19.14,
                'max_naf' => 45000,
            ],
            [
                'comprehensive' => '540',
                'credit_score' => '589',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 20.44,
                'max_naf' => 45000,
            ],
            [
                'comprehensive' => '500',
                'credit_score' => '539',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 22.24,
                'max_naf' => 30000,
            ],
            [
                'comprehensive' => '450',
                'credit_score' => '499',
                'term' => '36, 60, 84 months',
                'naf_fee' => 0,
                'rate' => 22.94,
                'max_naf' => 30000,
            ],
        ]);
    }
}
