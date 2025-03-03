<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CapitalBrokerageLoadingTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('capital_brokerage_loading')->truncate();
        DB::connection('quotes')->table('capital_brokerage_loading')->insert([
            [
                'earn_rate' => '0',
                'lender_rate' => '0',
            ],
            [
                'earn_rate' => '1',
                'lender_rate' => '0',
            ],
            [
                'earn_rate' => '1.5',
                'lender_rate' => '0',
            ],
            [
                'earn_rate' => '2',
                'lender_rate' => '0',
            ],
            [
                'earn_rate' => '2.5',
                'lender_rate' => '0',
            ],
            [
                'earn_rate' => '3',
                'lender_rate' => '0',
            ],
            [
                'earn_rate' => '4',
                'lender_rate' => '0.005',
            ],
            [
                'earn_rate' => '5',
                'lender_rate' => '0.01',
            ],
            [
                'earn_rate' => '6',
                'lender_rate' => '0.015',
            ],
        ]);
    }
}
