<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ANZEdgeBaseRatesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.

     *

     * @return void
     */
    public function run()
    {
        DB::connection('quotes')->table('anz_edge_base_rates')->truncate();

        DB::connection('quotes')->table('anz_edge_base_rates')->insert([
            [
                'category' => 'Commercial',

                'type' => 'All',

                'condition' => 'Vehicle Age',

                'condition_value' => '0 - 1',

                'ltv_condition' => '< 140%',

                'base_rate' => '7.85',
            ],

            [
                'category' => 'Commercial',

                'type' => 'Property Owner',

                'condition' => 'Vehicle Age',

                'condition_value' => '0 - 1',

                'ltv_condition' => '> 140%',

                'base_rate' => '7.85',
            ],

            [
                'category' => 'Commercial',

                'type' => 'Property Owner',

                'condition' => 'Vehicle Age',

                'condition_value' => '2 - Older',

                'ltv_condition' => '< 140%',

                'base_rate' => '8.85',
            ],

            [
                'category' => 'Commercial',

                'type' => 'Property Owner',

                'condition' => 'Vehicle Age',

                'condition_value' => '2 - Older',

                'ltv_condition' => '> 140%',

                'base_rate' => '8.85',
            ],

            [
                'category' => 'Consumer',

                'type' => 'Property Owner',

                'condition' => 'Vehicle Age',

                'condition_value' => '0 - 1',

                'ltv_condition' => '< 110%',

                'base_rate' => '0',
            ],

            [
                'category' => 'Consumer',

                'type' => 'Property Owner',

                'condition' => 'Vehicle Age',

                'condition_value' => '0 - 1',

                'ltv_condition' => '110% - 140%',

                'base_rate' => '0',
            ],

            [
                'category' => 'Consumer',

                'type' => 'Property Owner',

                'condition' => 'Vehicle Age',

                'condition_value' => '2 - Older',

                'ltv_condition' => '< 110%',

                'base_rate' => '0',
            ],

            [
                'category' => 'Consumer',

                'type' => 'Property Owner',

                'condition' => 'Vehicle Age',

                'condition_value' => '2 - Older',

                'ltv_condition' => '110% - 140%',

                'base_rate' => '0',
            ],

            [
                'category' => 'Consumer',

                'type' => 'Non-Property Owner',

                'condition' => 'Vehicle Age',

                'condition_value' => '0 - 1',

                'ltv_condition' => '< 110%',

                'base_rate' => '0',
            ],

            [
                'category' => 'Consumer',

                'type' => 'Non-Property Owner',

                'condition' => 'Vehicle Age',

                'condition_value' => '0 - 1',

                'ltv_condition' => '110% - 140%',

                'base_rate' => '0',
            ],

            [
                'category' => 'Consumer',

                'type' => 'Non-Property Owner',

                'condition' => 'Vehicle Age',

                'condition_value' => '2 - Older',

                'ltv_condition' => '< 110%',

                'base_rate' => '0',
            ],

            [
                'category' => 'Consumer',

                'type' => 'Non-Property Owner',

                'condition' => 'Vehicle Age',

                'condition_value' => '2 - Older',

                'ltv_condition' => '110% - 140%',

                'base_rate' => '0',
            ],
        ]);
    }
}
