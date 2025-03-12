<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LatitudeAprTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('latitude_apr')->truncate();
        DB::table('latitude_apr')->insert([
            // DIAMOND PLUS
            [
                'type' => 'Diamond+',
                'term' => '0-35m',
                'rate' => 8.99,
                'asset_type' => 'Motor Vehicle',
                'commission' => 'N/A',
            ],
            [
                'type' => 'Diamond+',
                'term' => '36-84m',
                'rate' => 10.99,
                'asset_type' => 'Motor Vehicle',
                'commission' => 'N/A',
            ],
            [
                'type' => 'Diamond+',
                'term' => '85+m',
                'rate' => 11.99,
                'asset_type' => 'Motor Vehicle',
                'commission' => 'N/A',
            ],

            // DIAMOND
            [
                'type' => 'Diamond',
                'term' => '0-35m',
                'rate' => 10.49,
                'asset_type' => 'Motor Vehicle',
                'commission' => 'N/A',
            ],
            [
                'type' => 'Diamond',
                'term' => '36-84m',
                'rate' => 12.99,
                'asset_type' => 'Motor Vehicle',
                'commission' => 'N/A',
            ],
            [
                'type' => 'Diamond',
                'term' => '85+m',
                'rate' => 13.99,
                'asset_type' => 'Motor Vehicle',
                'commission' => 'N/A',
            ],

            // SAPPHIRE
            [
                'type' => 'Sapphire',
                'term' => '0-35m',
                'rate' => 13.99,
                'asset_type' => 'Motor Vehicle',
                'commission' => 'N/A',
            ],
            [
                'type' => 'Sapphire',
                'term' => '36-84m',
                'rate' => 15.99,
                'asset_type' => 'Motor Vehicle',
                'commission' => 'N/A',
            ],
            [
                'type' => 'Sapphire',
                'term' => '85+m',
                'rate' => 16.99,
                'asset_type' => 'Motor Vehicle',
                'commission' => 'N/A',
            ],

            // RUBY
            [
                'type' => 'Ruby',
                'term' => '0-35m',
                'rate' => 16.99,
                'asset_type' => 'Motor Vehicle',
                'commission' => 'N/A',
            ],
            [
                'type' => 'Ruby',
                'term' => '36-84m',
                'rate' => 17.99,
                'asset_type' => 'Motor Vehicle',
                'commission' => 'N/A',
            ],
            [
                'type' => 'Ruby',
                'term' => '85+m',
                'rate' => 18.99,
                'asset_type' => 'Motor Vehicle',
                'commission' => 'N/A',
            ],

            // EMERALD
            [
                'type' => 'Emerald',
                'term' => '0-35m',
                'rate' => 18.99,
                'asset_type' => 'Motor Vehicle',
                'commission' => 'N/A',
            ],
            [
                'type' => 'Emerald',
                'term' => '36-84m',
                'rate' => 19.99,
                'asset_type' => 'Motor Vehicle',
                'commission' => 'N/A',
            ],
            [
                'type' => 'Emerald',
                'term' => '85+m',
                'rate' => 20.99,
                'asset_type' => 'Motor Vehicle',
                'commission' => 'N/A',
            ],

            // RECREATIONAL RATES
            [
                'type' => 'Diamond+',
                'term' => '0-1 Year',
                'rate' => 5.99,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],
            [
                'type' => 'Diamond+',
                'term' => '1-3 Years',
                'rate' => 7.99,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],
            [
                'type' => 'Diamond+',
                'term' => '3-7 Years',
                'rate' => 9.99,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],
            [
                'type' => 'Diamond+',
                'term' => '>7 Years',
                'rate' => 10.99,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],

            [
                'type' => 'Diamond',
                'term' => '0-1 Year',
                'rate' => 7.49,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],
            [
                'type' => 'Diamond',
                'term' => '1-3 Years',
                'rate' => 9.49,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],
            [
                'type' => 'Diamond',
                'term' => '3-7 Years',
                'rate' => 11.99,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],
            [
                'type' => 'Diamond',
                'term' => '>7 Years',
                'rate' => 12.99,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],

            [
                'type' => 'Sapphire',
                'term' => '0-1 Year',
                'rate' => 11.49,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],
            [
                'type' => 'Sapphire',
                'term' => '1-3 Years',
                'rate' => 12.99,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],
            [
                'type' => 'Sapphire',
                'term' => '3-7 Years',
                'rate' => 14.99,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],
            [
                'type' => 'Sapphire',
                'term' => '>7 Years',
                'rate' => 15.99,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],

            [
                'type' => 'Ruby',
                'term' => '0-1 Year',
                'rate' => 13.49,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],
            [
                'type' => 'Ruby',
                'term' => '1-3 Years',
                'rate' => 15.99,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],
            [
                'type' => 'Ruby',
                'term' => '3-7 Years',
                'rate' => 16.99,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],
            [
                'type' => 'Ruby',
                'term' => '>7 Years',
                'rate' => 17.99,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],

            [
                'type' => 'Emerald',
                'term' => '0-1 Year',
                'rate' => 14.49,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],
            [
                'type' => 'Emerald',
                'term' => '1-3 Years',
                'rate' => 17.99,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],
            [
                'type' => 'Emerald',
                'term' => '3-7 Years',
                'rate' => 18.99,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],
            [
                'type' => 'Emerald',
                'term' => '>7 Years',
                'rate' => 19.99,
                'asset_type' => 'Leisure Goods',
                'commission' => 4.50,
            ],
        ]);
    }
}
