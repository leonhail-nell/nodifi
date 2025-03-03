<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AutopayBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('autopay_base_rates')->truncate();
        DB::connection('quotes')->table('autopay_base_rates')->insert([
            [
                'credit_score' => '850+',
                'age' => 'New',
                'lvr' => '<=90%',
                'rate' => 7.60,
            ],
            [
                'credit_score' => '850+',
                'age' => 'New',
                'lvr' => '>90%-110%',
                'rate' => 7.95,
            ],
            [
                'credit_score' => '850+',
                'age' => 'New',
                'lvr' => '>110%-130%',
                'rate' => 8.10,
            ],
            [
                'credit_score' => '850+',
                'age' => '0-5',
                'lvr' => '<=90%',
                'rate' => 7.80,
            ],
            [
                'credit_score' => '850+',
                'age' => '0-5',
                'lvr' => '>90%-110%',
                'rate' => 8.15,
            ],
            [
                'credit_score' => '850+',
                'age' => '0-5',
                'lvr' => '>110%-130%',
                'rate' => 8.30,
            ],
            [
                'credit_score' => '850+',
                'age' => '0-9',
                'lvr' => '<=90%',
                'rate' => 8.60,
            ],
            [
                'credit_score' => '850+',
                'age' => '0-9',
                'lvr' => '>90%-110%',
                'rate' => 8.95,
            ],
            [
                'credit_score' => '850+',
                'age' => '0-9',
                'lvr' => '>110%-130%',
                'rate' => 9.10,
            ],
            [
                'credit_score' => '850+',
                'age' => '10+',
                'lvr' => '<=90%',
                'rate' => 10.00,
            ],
            [
                'credit_score' => '850+',
                'age' => '10+',
                'lvr' => '>90%-110%',
                'rate' => 10.35,
            ],
            [
                'credit_score' => '850+',
                'age' => '10+',
                'lvr' => '>110%-130%',
                'rate' => 10.50,
            ],
            [
                'credit_score' => '750-849',
                'age' => 'New',
                'lvr' => '<=90%',
                'rate' => 8.10,
            ],
            [
                'credit_score' => '750-849',
                'age' => 'New',
                'lvr' => '>90%-110%',
                'rate' => 8.45,
            ],
            [
                'credit_score' => '750-849',
                'age' => 'New',
                'lvr' => '>110%-130%',
                'rate' => 8.60,
            ],
            [
                'credit_score' => '750-849',
                'age' => '0-5',
                'lvr' => '<=90%',
                'rate' => 8.30,
            ],
            [
                'credit_score' => '750-849',
                'age' => '0-5',
                'lvr' => '>90%-110%',
                'rate' => 8.65,
            ],
            [
                'credit_score' => '750-849',
                'age' => '0-5',
                'lvr' => '>110%-130%',
                'rate' => 8.80,
            ],
            [
                'credit_score' => '750-849',
                'age' => '0-9',
                'lvr' => '<=90%',
                'rate' => 9.10,
            ],
            [
                'credit_score' => '750-849',
                'age' => '0-9',
                'lvr' => '>90%-110%',
                'rate' => 9.45,
            ],
            [
                'credit_score' => '750-849',
                'age' => '0-9',
                'lvr' => '>110%-130%',
                'rate' => 9.60,
            ],
            [
                'credit_score' => '750-849',
                'age' => '10+',
                'lvr' => '<=90%',
                'rate' => 10.50,
            ],
            [
                'credit_score' => '750-849',
                'age' => '10+',
                'lvr' => '>90%-110%',
                'rate' => 10.85,
            ],
            [
                'credit_score' => '750-849',
                'age' => '10+',
                'lvr' => '>110%-130%',
                'rate' => 11.00,
            ],
            [
                'credit_score' => '650-749',
                'age' => 'New',
                'lvr' => '<=90%',
                'rate' => 8.40,
            ],
            [
                'credit_score' => '650-749',
                'age' => 'New',
                'lvr' => '>90%-110%',
                'rate' => 8.75,
            ],
            [
                'credit_score' => '650-749',
                'age' => 'New',
                'lvr' => '>110%-130%',
                'rate' => 8.90,
            ],
            [
                'credit_score' => '650-749',
                'age' => '0-5',
                'lvr' => '<=90%',
                'rate' => 8.60,
            ],
            [
                'credit_score' => '650-749',
                'age' => '0-5',
                'lvr' => '>90%-110%',
                'rate' => 8.95,
            ],
            [
                'credit_score' => '650-749',
                'age' => '0-5',
                'lvr' => '>110%-130%',
                'rate' => 9.10,
            ],
            [
                'credit_score' => '650-749',
                'age' => '0-9',
                'lvr' => '<=90%',
                'rate' => 9.40,
            ],
            [
                'credit_score' => '650-749',
                'age' => '0-9',
                'lvr' => '>90%-110%',
                'rate' => 9.75,
            ],
            [
                'credit_score' => '650-749',
                'age' => '0-9',
                'lvr' => '>110%-130%',
                'rate' => 9.90,
            ],
            [
                'credit_score' => '650-749',
                'age' => '10+',
                'lvr' => '<=90%',
                'rate' => 10.80,
            ],
            [
                'credit_score' => '650-749',
                'age' => '10+',
                'lvr' => '>90%-110%',
                'rate' => 11.15,
            ],
            [
                'credit_score' => '650-749',
                'age' => '10+',
                'lvr' => '>110%-130%',
                'rate' => 11.30,
            ],
        ]);
    }
}
