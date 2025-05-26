<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FlexiCommercialBaseRateTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('flexicomm_base_rates')->truncate();
        DB::connection('quotes')->table('flexicomm_base_rates')->insert([
            [
                'category' => 'Primary',
                'amount_financed_range' => '$10,000 - $20,000',
                'rate' => 12.90,
            ],
            [
                'category' => 'Primary',
                'amount_financed_range' => '$20,001.00 - $50,000',
                'rate' => 10.40,
            ],
            [
                'category' => 'Primary',
                'amount_financed_range' => '$50,001.00 - $150,000',
                'rate' => 8.65,
            ],
            [
                'category' => 'Primary',
                'amount_financed_range' => '$150,001.00 Plus',
                'rate' => 8.15,
            ],
            [
                'category' => 'Secondary',
                'amount_financed_range' => '$10,000 - $20,000',
                'rate' => 13.40,
            ],
            [
                'category' => 'Secondary',
                'amount_financed_range' => '$20,001.00 - $50,000',
                'rate' => 10.65,
            ],
            [
                'category' => 'Secondary',
                'amount_financed_range' => '$50,001.00 - $150,000',
                'rate' => 8.90,
            ],
            [
                'category' => 'Secondary',
                'amount_financed_range' => '$150,001.00 Plus',
                'rate' => 8.40,
            ],
            [
                'category' => 'Tertiary',
                'amount_financed_range' => '$10,000 - $20,000',
                'rate' => 15.90,
            ],
            [
                'category' => 'Tertiary',
                'amount_financed_range' => '$20,001.00 - $50,000',
                'rate' => 14.90,
            ],
            [
                'category' => 'Tertiary',
                'amount_financed_range' => '$50,001.00 - $150,000',
                'rate' => 13.90,
            ],
            [
                'category' => 'Tertiary',
                'amount_financed_range' => '$150,001.00 Plus',
                'rate' => 12.90,
            ],
            [
                'category' => 'Flexi Assist',
                'amount_financed_range' => 'Primary & Secondary',
                'rate' => 17.75,
            ],
            [
                'category' => 'Flexi Assist',
                'amount_financed_range' => 'Tertiary',
                'rate' => 19.75,
            ],
            [
                'category' => 'Flexi Premium',
                'amount_financed_range' => 'Primary - 50k-100k',
                'rate' => 6.65,
            ],
            [
                'category' => 'Flexi Premium',
                'amount_financed_range' => 'Primary - 100k Plus',
                'rate' => 6.65,
            ],
            [
                'category' => 'Flexi Premium',
                'amount_financed_range' => 'Secondary - 50k-100k',
                'rate' => 8.04,
            ],
            [
                'category' => 'Flexi Premium',
                'amount_financed_range' => 'Secondary - 100k Plus',
                'rate' => 7.54,
            ],
        ]);
    }
}
