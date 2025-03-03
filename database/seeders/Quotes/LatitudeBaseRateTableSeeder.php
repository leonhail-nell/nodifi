<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LatitudeBaseRateTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('latitude_base_rate')->truncate();
        DB::connection('quotes')->table('latitude_base_rate')->insert([
            // Asset Broker
            [
                'type' => 'Asset Broker',
                'tier' => '1',
                'credit_score' => '1050+',
                'rate' => 9.99,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '2',
                'credit_score' => '980 - 1049',
                'rate' => 10.49,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '3',
                'credit_score' => '910 - 979',
                'rate' => 10.99,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '4',
                'credit_score' => '860 - 909',
                'rate' => 11.49,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '5',
                'credit_score' => '810 - 859',
                'rate' => 12.49,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '6',
                'credit_score' => '790 - 809',
                'rate' => 13.49,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '7',
                'credit_score' => '770 - 789',
                'rate' => 14.74,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '8',
                'credit_score' => '755 - 769',
                'rate' => 15.99,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '9',
                'credit_score' => '740 - 754',
                'rate' => 16.49,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '10',
                'credit_score' => '725 - 739',
                'rate' => 16.99,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '11',
                'credit_score' => '715 - 724',
                'rate' => 17.49,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '12',
                'credit_score' => '700 - 714',
                'rate' => 18.24,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '13',
                'credit_score' => '680 - 699',
                'rate' => 19.24,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '14',
                'credit_score' => '655 - 679',
                'rate' => 20.24,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '15',
                'credit_score' => '360 - 654',
                'rate' => 21.24,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '16',
                'credit_score' => '610 - 629',
                'rate' => 22.24,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '17',
                'credit_score' => '595 - 609',
                'rate' => 23.24,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '18',
                'credit_score' => '580 - 594',
                'rate' => 24.24,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '19',
                'credit_score' => '557 - 579',
                'rate' => 25.24,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '20',
                'credit_score' => '530 - 556',
                'rate' => 25.74,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '21',
                'credit_score' => '505 - 529',
                'rate' => 26.24,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '22',
                'credit_score' => '480 - 504',
                'rate' => 26.74,
            ],
            [
                'type' => 'Asset Broker',
                'tier' => '23',
                'credit_score' => '475 - 479',
                'rate' => 27.99,
            ],

            // Mortgage Broker
            [
                'type' => 'Mortgage Broker',
                'tier' => '1',
                'credit_score' => '1050+',
                'rate' => 8.99,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '2',
                'credit_score' => '980 - 1049',
                'rate' => 9.49,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '3',
                'credit_score' => '910 - 979',
                'rate' => 9.99,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '4',
                'credit_score' => '860 - 909',
                'rate' => 10.49,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '5',
                'credit_score' => '810 - 859',
                'rate' => 11.49,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '6',
                'credit_score' => '790 - 809',
                'rate' => 12.49,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '7',
                'credit_score' => '770 - 789',
                'rate' => 13.74,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '8',
                'credit_score' => '755 - 769',
                'rate' => 14.99,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '9',
                'credit_score' => '740 - 754',
                'rate' => 15.49,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '10',
                'credit_score' => '725 - 739',
                'rate' => 15.99,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '11',
                'credit_score' => '715 - 724',
                'rate' => 16.49,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '12',
                'credit_score' => '700 - 714',
                'rate' => 17.24,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '13',
                'credit_score' => '680 - 699',
                'rate' => 18.24,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '14',
                'credit_score' => '655 - 679',
                'rate' => 19.24,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '15',
                'credit_score' => '360 - 654',
                'rate' => 20.24,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '16',
                'credit_score' => '610 - 629',
                'rate' => 21.24,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '17',
                'credit_score' => '595 - 609',
                'rate' => 22.24,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '18',
                'credit_score' => '580 - 594',
                'rate' => 23.24,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '19',
                'credit_score' => '557 - 579',
                'rate' => 24.24,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '20',
                'credit_score' => '530 - 556',
                'rate' => 24.74,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '21',
                'credit_score' => '505 - 529',
                'rate' => 25.24,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '22',
                'credit_score' => '480 - 504',
                'rate' => 25.74,
            ],
            [
                'type' => 'Mortgage Broker',
                'tier' => '23',
                'credit_score' => '475 - 479',
                'rate' => 26.99,
            ],
        ]);
    }
}
