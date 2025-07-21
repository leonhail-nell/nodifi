<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AMMFBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('ammf_base_rates')->truncate();
        DB::connection('quotes')->table('ammf_base_rates')->insert([
            [
                'asset_type' => 'Consumer Marine & Motorcycle',
                'criteria' => 'Prime Plus',
                'amount' => 'Under $35,000',
                'rate' => '9.45',
            ],
            [
                'asset_type' => 'Consumer Marine & Motorcycle',
                'criteria' => 'Prime',
                'amount' => 'Under $35,000',
                'rate' => '10.95',
            ],
            [
                'asset_type' => 'Consumer Marine & Motorcycle',
                'criteria' => 'Standard',
                'amount' => 'Under $35,000',
                'rate' => '12.95',
            ],
            [
                'asset_type' => 'Consumer Marine & Motorcycle',
                'criteria' => 'Limited',
                'amount' => 'Under $35,000',
                'rate' => '14.25',
            ],
            [
                'asset_type' => 'Consumer Marine & Motorcycle',
                'criteria' => 'Prime Plus',
                'amount' => 'Over $35,000',
                'rate' => '8.95',
            ],
            [
                'asset_type' => 'Consumer Marine & Motorcycle',
                'criteria' => 'Prime',
                'amount' => 'Over $35,000',
                'rate' => '10.45',
            ],
            [
                'asset_type' => 'Consumer Marine & Motorcycle',
                'criteria' => 'Standard',
                'amount' => 'Over $35,000',
                'rate' => '12.45',
            ],
            [
                'asset_type' => 'Consumer Marine & Motorcycle',
                'criteria' => 'Limited',
                'amount' => 'Over $35,000',
                'rate' => '13.75',
            ],
            [
                'asset_type' => 'Consumer Marine & Motorcycle',
                'criteria' => 'Prime Plus',
                'amount' => '$500,000 to $999,999',
                'rate' => '9.35',
            ],
            [
                'asset_type' => 'Consumer Marine & Motorcycle',
                'criteria' => 'Prime',
                'amount' => '$500,000 to $999,999',
                'rate' => '10.35',
            ],
            [
                'asset_type' => 'Consumer Marine & Motorcycle',
                'criteria' => 'Standard',
                'amount' => '$500,000 to $999,999',
                'rate' => '12.35',
            ],
            [
                'asset_type' => 'Consumer Marine & Motorcycle',
                'criteria' => 'Limited',
                'amount' => '$500,000 to $999,999',
                'rate' => '12.75',
            ],

            [
                'asset_type' => 'Commercial Rate Plan',
                'criteria' => 'New',
                'amount' => 'Base Rate <= $34,999 NAF',
                'rate' => '8.95',
            ],
            [
                'asset_type' => 'Commercial Rate Plan',
                'criteria' => 'New',
                'amount' => 'Base Rate > $35,000 NAF',
                'rate' => '7.95',
            ],
            [
                'asset_type' => 'Commercial Rate Plan',
                'criteria' => 'Used or Private',
                'amount' => 'Base Rate <= $34,999 NAF',
                'rate' => '9.95',
            ],
            [
                'asset_type' => 'Commercial Rate Plan',
                'criteria' => 'Used or Private',
                'amount' => 'Base Rate > $35,000 NAF',
                'rate' => '8.95',
            ],
        ]);
    }
}
