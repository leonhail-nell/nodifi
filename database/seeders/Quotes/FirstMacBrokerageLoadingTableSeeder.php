<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FirstMacBrokerageLoadingTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('firstmac_brokerage_loading')->truncate();
        DB::connection('quotes')->table('firstmac_brokerage_loading')->insert([
            [
                'earn_rate' => '0',
                'lender_rate' => '0',
            ],
            [
                'earn_rate' => '0.5',
                'lender_rate' => '0.005',
            ],
            [
                'earn_rate' => '1',
                'lender_rate' => '0.01',
            ],
            [
                'earn_rate' => '1.5',
                'lender_rate' => '0.015',
            ],
            [
                'earn_rate' => '2',
                'lender_rate' => '0.02',
            ],
            [
                'earn_rate' => '2.5',
                'lender_rate' => '0.025',
            ],
            [
                'earn_rate' => '3',
                'lender_rate' => '0.03',
            ],
            [
                'earn_rate' => '3.5',
                'lender_rate' => '0.035',
            ],
            [
                'earn_rate' => '4',
                'lender_rate' => '0.04',
            ],
            [
                'earn_rate' => '5',
                'lender_rate' => '0.05',
            ],
            [
                'earn_rate' => '6',
                'lender_rate' => '0.06',
            ],
            [
                'earn_rate' => '7',
                'lender_rate' => '0.07',
            ],
        ]);
    }
}
