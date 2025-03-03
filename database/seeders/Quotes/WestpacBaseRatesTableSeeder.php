<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WestpacBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('westpac_base_rates')->truncate();

        DB::connection('quotes')->table('westpac_base_rates')->insert([
            [
                'asset_type' => 'CHART 1 - EF XPRESS',
                'amount' => '24 - 48',
                'column' => 'Licenced Dealer',
                'rate' => '7.19',
            ],
            [
                'asset_type' => 'CHART 1 - EF XPRESS',
                'amount' => '24 - 48',
                'column' => 'Private Sale',
                'rate' => '7.61',
            ],
            [
                'asset_type' => 'CHART 1 - EF XPRESS',
                'amount' => '24 - 48',
                'column' => 'Other Equipment',
                'rate' => '7.61',
            ],
            [
                'asset_type' => 'CHART 1 - EF XPRESS',
                'amount' => '49 - 60',
                'column' => 'Licenced Dealer',
                'rate' => '7.39',
            ],
            [
                'asset_type' => 'CHART 1 - EF XPRESS',
                'amount' => '49 - 60',
                'column' => 'Private Sale',
                'rate' => '7.81',
            ],
            [
                'asset_type' => 'CHART 1 - EF XPRESS',
                'amount' => '49 - 60',
                'column' => 'Other Equipment',
                'rate' => '7.81',
            ],

            [
                'asset_type' => 'CHART 2 - Motor Vehicles',
                'amount' => '15,000 - 20,000',
                'column' => '24-36 months',
                'rate' => '9.41',
            ],
            [
                'asset_type' => 'CHART 2 - Motor Vehicles',
                'amount' => '15,000 - 20,000',
                'column' => '48 months',
                'rate' => '9.41',
            ],
            [
                'asset_type' => 'CHART 2 - Motor Vehicles',
                'amount' => '15,000 - 20,000',
                'column' => '60 months',
                'rate' => '9.61',
            ],
            [
                'asset_type' => 'CHART 2 - Motor Vehicles',
                'amount' => '20,000 - 50,000',
                'column' => '24-36 months',
                'rate' => '7.86',
            ],
            [
                'asset_type' => 'CHART 2 - Motor Vehicles',
                'amount' => '20,000 - 50,000',
                'column' => '48 months',
                'rate' => '7.96',
            ],
            [
                'asset_type' => 'CHART 2 - Motor Vehicles',
                'amount' => '20,000 - 50,000',
                'column' => '60 months',
                'rate' => '8.16',
            ],
            [
                'asset_type' => 'CHART 2 - Motor Vehicles',
                'amount' => '50,000 - 150,000',
                'column' => '24-36 months',
                'rate' => '7.76',
            ],
            [
                'asset_type' => 'CHART 2 - Motor Vehicles',
                'amount' => '50,000 - 150,000',
                'column' => '48 months',
                'rate' => '7.86',
            ],
            [
                'asset_type' => 'CHART 2 - Motor Vehicles',
                'amount' => '50,000 - 150,000',
                'column' => '60 months',
                'rate' => '8.06',
            ],
            [
                'asset_type' => 'CHART 2 - Motor Vehicles',
                'amount' => '150,000 - PLUS',
                'column' => '24-36 months',
                'rate' => '7.76',
            ],
            [
                'asset_type' => 'CHART 2 - Motor Vehicles',
                'amount' => '150,000 - PLUS',
                'column' => '48 months',
                'rate' => '7.86',
            ],
            [
                'asset_type' => 'CHART 2 - Motor Vehicles',
                'amount' => '150,000 - PLUS',
                'column' => '60 months',
                'rate' => '8.06',
            ],

            [
                'asset_type' => 'CHART 3 - Plant & Equipment',
                'amount' => '15,000 - 20,000',
                'column' => '24-36 months',
                'rate' => '9.66',
            ],
            [
                'asset_type' => 'CHART 3 - Plant & Equipment',
                'amount' => '15,000 - 20,000',
                'column' => '48 months',
                'rate' => '9.80',
            ],
            [
                'asset_type' => 'CHART 3 - Plant & Equipment',
                'amount' => '15,000 - 20,000',
                'column' => '60 months',
                'rate' => '10.00',
            ],
            [
                'asset_type' => 'CHART 3 - Plant & Equipment',
                'amount' => '20,000 - 50,000',
                'column' => '24-36 months',
                'rate' => '8.16',
            ],
            [
                'asset_type' => 'CHART 3 - Plant & Equipment',
                'amount' => '20,000 - 50,000',
                'column' => '48 months',
                'rate' => '8.30',
            ],
            [
                'asset_type' => 'CHART 3 - Plant & Equipment',
                'amount' => '20,000 - 50,000',
                'column' => '60 months',
                'rate' => '8.50',
            ],
            [
                'asset_type' => 'CHART 3 - Plant & Equipment',
                'amount' => '50,000 - 150,000',
                'column' => '24-36 months',
                'rate' => '7.96',
            ],
            [
                'asset_type' => 'CHART 3 - Plant & Equipment',
                'amount' => '50,000 - 150,000',
                'column' => '48 months',
                'rate' => '8.06',
            ],
            [
                'asset_type' => 'CHART 3 - Plant & Equipment',
                'amount' => '50,000 - 150,000',
                'column' => '60 months',
                'rate' => '8.26',
            ],
            [
                'asset_type' => 'CHART 3 - Plant & Equipment',
                'amount' => '150,000 - PLUS',
                'column' => '24-36 months',
                'rate' => '7.96',
            ],
            [
                'asset_type' => 'CHART 3 - Plant & Equipment',
                'amount' => '150,000 - PLUS',
                'column' => '48 months',
                'rate' => '8.06',
            ],
            [
                'asset_type' => 'CHART 3 - Plant & Equipment',
                'amount' => '150,000 - PLUS',
                'column' => '60 months',
                'rate' => '8.26',
            ],
        ]);
    }
}
