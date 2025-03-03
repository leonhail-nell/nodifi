<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;

class MetroBrokerageLoadingTableSeeder extends Seeder
{
    public function run()
    {
        $now = Date::now();

        DB::connection('quotes')->table('metro_brokerage_loading')->truncate();
        DB::connection('quotes')->table('metro_brokerage_loading')->insert([
            [
                'earn_rate' => '0',
                'lender_rate' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'earn_rate' => '.5',
                'lender_rate' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'earn_rate' => '1',
                'lender_rate' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'earn_rate' => '1.5',
                'lender_rate' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'earn_rate' => '2',
                'lender_rate' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'earn_rate' => '2.5',
                'lender_rate' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'earn_rate' => '3',
                'lender_rate' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'earn_rate' => '3.5',
                'lender_rate' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'earn_rate' => '4',
                'lender_rate' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'earn_rate' => '4.5',
                'lender_rate' => '0.005',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'earn_rate' => '5',
                'lender_rate' => '0.005',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'earn_rate' => '5.5',
                'lender_rate' => '0.01',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'earn_rate' => '6',
                'lender_rate' => '0.01',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'earn_rate' => '6.5',
                'lender_rate' => '0.015',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'earn_rate' => '7',
                'lender_rate' => '0.015',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'earn_rate' => '7.5',
                'lender_rate' => '0.02',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'earn_rate' => '8',
                'lender_rate' => '0.02',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
