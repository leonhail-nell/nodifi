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
                'rate' => 13.65,
            ],
            [
                'category' => 'Primary',
                'amount_financed_range' => '$20,001.00 - $50,000',
                'rate' => 11.15,
            ],
            [
                'category' => 'Primary',
                'amount_financed_range' => '$50,001.00 - $150,000',
                'rate' => 9.40,
            ],
            [
                'category' => 'Primary',
                'amount_financed_range' => '$150,001.00 Plus',
                'rate' => 8.40,
            ],
            [
                'category' => 'Secondary',
                'amount_financed_range' => '$10,000 - $20,000',
                'rate' => 14.15,
            ],
            [
                'category' => 'Secondary',
                'amount_financed_range' => '$20,001.00 - $50,000',
                'rate' => 11.40,
            ],
            [
                'category' => 'Secondary',
                'amount_financed_range' => '$50,001.00 - $150,000',
                'rate' => 9.65,
            ],
            [
                'category' => 'Secondary',
                'amount_financed_range' => '$150,001.00 Plus',
                'rate' => 9.15,
            ],
            [
                'category' => 'Tertiary',
                'amount_financed_range' => '$10,000 - $20,000',
                'rate' => 16.65,
            ],
            [
                'category' => 'Tertiary',
                'amount_financed_range' => '$20,001.00 - $50,000',
                'rate' => 15.95,
            ],
            [
                'category' => 'Tertiary',
                'amount_financed_range' => '$50,001.00 - $150,000',
                'rate' => 14.65,
            ],
            [
                'category' => 'Tertiary',
                'amount_financed_range' => '$150,001.00 Plus',
                'rate' => 13.65,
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
                'rate' => 8.34,
            ],
            [
                'category' => 'Flexi Premium',
                'amount_financed_range' => 'Primary - 100k Plus',
                'rate' => 7.84,
            ],
            [
                'category' => 'Flexi Premium',
                'amount_financed_range' => 'Secondary - 50k-100k',
                'rate' => 8.34,
            ],
            [
                'category' => 'Flexi Premium',
                'amount_financed_range' => 'Secondary - 100k Plus',
                'rate' => 7.84,
            ],
        ]);
    }
}
