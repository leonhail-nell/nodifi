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
                'naf_range' => '$5,000 - $25,000',
                'asset_type' => 'Primary and Auto',
                'rate' => 11.99,
            ],
            [
                'category' => 'Property Owner',
                'naf_range' => '$5,000 - $25,000',
                'asset_type' => 'Secondary',
                'rate' => 13.74,
            ],
            [
                'category' => 'Property Owner',
                'naf_range' => '$5,000 - $25,000',
                'asset_type' => 'Tertiary',
                'rate' => 17.49,
            ],

            [
                'category' => 'Property Owner',
                'naf_range' => '$25,001 - $50,000',
                'asset_type' => 'Primary and Auto',
                'rate' => 9.49,
            ],
            [
                'category' => 'Property Owner',
                'naf_range' => '$25,001 - $50,000',
                'asset_type' => 'Secondary',
                'rate' => 11.24,
            ],
            [
                'category' => 'Property Owner',
                'naf_range' => '$25,001 - $50,000',
                'asset_type' => 'Tertiary',
                'rate' => 14.99,
            ],

            [
                'category' => 'Property Owner',
                'naf_range' => '$50,001 - $150,000',
                'asset_type' => 'Primary and Auto',
                'rate' => 7.99,
            ],
            [
                'category' => 'Property Owner',
                'naf_range' => '$50,001 - $150,000',
                'asset_type' => 'Secondary',
                'rate' => 10.14,
            ],
            [
                'category' => 'Property Owner',
                'naf_range' => '$50,001 - $150,000',
                'asset_type' => 'Tertiary',
                'rate' => 13.89,
            ],

            [
                'category' => 'Property Owner',
                'naf_range' => '> $150,000',
                'asset_type' => 'Primary and Auto',
                'rate' => 7.89,
            ],
            [
                'category' => 'Property Owner',
                'naf_range' => '> $150,000',
                'asset_type' => 'Secondary',
                'rate' => 10.04,
            ],
            [
                'category' => 'Property Owner',
                'naf_range' => '> $150,000',
                'asset_type' => 'Tertiary',
                'rate' => 0,
            ],
        ]);
    }
}
