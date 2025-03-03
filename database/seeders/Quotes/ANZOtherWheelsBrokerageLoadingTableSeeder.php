<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ANZOtherWheelsBrokerageLoadingTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('anz_other_wheels_brokerage_loading')->truncate();
        DB::connection('quotes')->table('anz_other_wheels_brokerage_loading')->insert([
            [
                'rate' => 0,
                'lender_add' => 0,
            ],
            [
                'rate' => 0.5,
                'lender_add' => 0,
            ],
            [
                'rate' => 1,
                'lender_add' => 0,
            ],
            [
                'rate' => 1.5,
                'lender_add' => 0,
            ],
            [
                'rate' => 2,
                'lender_add' => 0,
            ],
            [
                'rate' => 2.5,
                'lender_add' => 0,
            ],
            [
                'rate' => 3,
                'lender_add' => 0,
            ],
            [
                'rate' => 3.5,
                'lender_add' => 0,
            ],
            [
                'rate' => 3.85,
                'lender_add' => 0,
            ],
            [
                'rate' => 4.40,
                'lender_add' => 0,
            ],
        ]);
    }
}
