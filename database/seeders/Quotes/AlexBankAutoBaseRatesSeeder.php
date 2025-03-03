<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlexBankAutoBaseRatesSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('alex_bank_auto_base_rates')->truncate();
        DB::connection('quotes')->table('alex_bank_auto_base_rates')->insert([
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => '951 - PLUS',
                'age' => 'Age 0-7 years',
                'rate' => 7.24,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => '901 - 950',
                'age' => 'Age 0-7 years',
                'rate' => 7.99,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => '851 - 900',
                'age' => 'Age 0-7 years',
                'rate' => 8.49,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => '801 - 850',
                'age' => 'Age 0-7 years',
                'rate' => 8.99,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => '751 - 800',
                'age' => 'Age 0-7 years',
                'rate' => 9.99,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => '701 - 750',
                'age' => 'Age 0-7 years',
                'rate' => 11.49,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => '651 - 700',
                'age' => 'Age 0-7 years',
                'rate' => 13.49,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => '601 - 650',
                'age' => 'Age 0-7 years',
                'rate' => 15.49,
            ],
        ]);
    }
}
