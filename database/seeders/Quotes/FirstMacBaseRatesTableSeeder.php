<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FirstMacBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('firstmac_base_rates')->truncate();
        DB::connection('quotes')->table('firstmac_base_rates')->insert([
            [
                'category' => 'a',
                'amount_financed_from' => '5000',
                'amount_financed_to' => 'plus',
                'term' => 'New',
                'rate' => '8.09',
            ],
            [
                'category' => 'a',
                'amount_financed_from' => '5000',
                'amount_financed_to' => 'plus',
                'term' => '0-3 years',
                'rate' => '9.09',
            ],
            [
                'category' => 'a',
                'amount_financed_from' => '5000',
                'amount_financed_to' => 'plus',
                'term' => '4-5 years',
                'rate' => '9.29',
            ],
            [
                'category' => 'a',
                'amount_financed_from' => '5000',
                'amount_financed_to' => 'plus',
                'term' => '6-7 years',
                'rate' => '10.09',
            ],
            [
                'category' => 'a',
                'amount_financed_from' => '5000',
                'amount_financed_to' => 'plus',
                'term' => '8-12 years',
                'rate' => '13.79',
            ],
        ]);
    }
}
