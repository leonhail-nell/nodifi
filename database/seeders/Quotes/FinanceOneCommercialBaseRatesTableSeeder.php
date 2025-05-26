<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FinanceOneCommercialBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('finance_one_base_rates')->truncate();
        DB::connection('quotes')->table('finance_one_base_rates')->insert([
            [
                'category' => 'Silver',
                'rate' => '20.45',
            ],
            [
                'category' => 'Gold',
                'rate' => '17.45',
            ],
            [
                'category' => 'Platinum',
                'rate' => '13.95',
            ],
            [
                'category' => 'Plus',
                'rate' => '12.45',
            ],
        ]);
    }
}
