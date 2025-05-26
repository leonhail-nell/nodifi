<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SelfcoLeasingBaseRateTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('selfco_base_rates')->truncate();
        DB::connection('quotes')->table('selfco_base_rates')->insert([
            [
                'category' => 'Property Owner',
                'naf_range' => 'All',
                'asset_type' => 'Primary and Auto',
                'rate' => 7.49,
            ],
            [
                'category' => 'Property Owner',
                'naf_range' => 'All',
                'asset_type' => 'Secondary',
                'rate' => 9.60,
            ],
            [
                'category' => 'Property Owner',
                'naf_range' => 'All',
                'asset_type' => 'Tertiary',
                'rate' => 12.90,
            ],
        ]);
    }
}
