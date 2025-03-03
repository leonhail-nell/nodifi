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
                'sub_category' => 'A - Homeowner',
                'max_term' => '72',
                'max_lend' => '150000',
                'rate' => 9.45,
                'asset_type' => 'Primary',
            ],
            [
                'category' => 'Property Owner',
                'sub_category' => 'B - Homeowner',
                'max_term' => '60',
                'max_lend' => '75000',
                'rate' => 10.95,
                'asset_type' => 'Primary',
            ],
            [
                'category' => 'Property Owner',
                'sub_category' => 'C - Homeowner',
                'max_term' => '60',
                'max_lend' => '25000',
                'rate' => 13.95,
                'asset_type' => 'Primary',
            ],

            [
                'category' => 'Property Owner',
                'sub_category' => 'A - Homeowner',
                'max_term' => '72',
                'max_lend' => '150000',
                'rate' => 10.45,
                'asset_type' => 'Secondary',
            ],
            [
                'category' => 'Property Owner',
                'sub_category' => 'B - Homeowner',
                'max_term' => '60',
                'max_lend' => '75000',
                'rate' => 11.95,
                'asset_type' => 'Secondary',
            ],
            [
                'category' => 'Property Owner',
                'sub_category' => 'C - Homeowner',
                'max_term' => '60',
                'max_lend' => '25000',
                'rate' => 14.95,
                'asset_type' => 'Secondary',
            ],

            [
                'category' => 'Property Owner',
                'sub_category' => 'A - Homeowner',
                'max_term' => '72',
                'max_lend' => '150000',
                'rate' => 14.45,
                'asset_type' => 'Tertiary',
            ],
            [
                'category' => 'Property Owner',
                'sub_category' => 'B - Homeowner',
                'max_term' => '60',
                'max_lend' => '75000',
                'rate' => 15.95,
                'asset_type' => 'Tertiary',
            ],
            [
                'category' => 'Property Owner',
                'sub_category' => 'C - Homeowner',
                'max_term' => '60',
                'max_lend' => '25000',
                'rate' => 18.95,
                'asset_type' => 'Tertiary',
            ],

            [
                'category' => 'Non Property Owner',
                'sub_category' => 'A - Renter',
                'max_term' => '60',
                'max_lend' => '75000',
                'rate' => 10.45,
                'asset_type' => 'Primary',
            ],
            [
                'category' => 'Non Property Owner',
                'sub_category' => 'B - Renter',
                'max_term' => '60',
                'max_lend' => '50000',
                'rate' => 11.95,
                'asset_type' => 'Primary',
            ],
            [
                'category' => 'Non Property Owner',
                'sub_category' => 'C - Renter',
                'max_term' => '60',
                'max_lend' => '25000',
                'rate' => 14.95,
                'asset_type' => 'Primary',
            ],

            [
                'category' => 'Non Property Owner',
                'sub_category' => 'A - Renter',
                'max_term' => '60',
                'max_lend' => '75000',
                'rate' => 11.45,
                'asset_type' => 'Secondary',
            ],
            [
                'category' => 'Non Property Owner',
                'sub_category' => 'B - Renter',
                'max_term' => '60',
                'max_lend' => '50000',
                'rate' => 12.95,
                'asset_type' => 'Secondary',
            ],
            [
                'category' => 'Non Property Owner',
                'sub_category' => 'C - Renter',
                'max_term' => '60',
                'max_lend' => '25000',
                'rate' => 15.95,
                'asset_type' => 'Secondary',
            ],

            [
                'category' => 'Non Property Owner',
                'sub_category' => 'A - Renter',
                'max_term' => '60',
                'max_lend' => '75000',
                'rate' => 15.45,
                'asset_type' => 'Tertiary',
            ],
            [
                'category' => 'Non Property Owner',
                'sub_category' => 'B - Renter',
                'max_term' => '60',
                'max_lend' => '50000',
                'rate' => 16.95,
                'asset_type' => 'Tertiary',
            ],
            [
                'category' => 'Non Property Owner',
                'sub_category' => 'C - Renter',
                'max_term' => '60',
                'max_lend' => '25000',
                'rate' => 19.95,
                'asset_type' => 'Tertiary',
            ],
        ]);
    }
}
