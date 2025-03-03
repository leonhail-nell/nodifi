<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ANZOtherWheelsBaseRatesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.

     *

     * @return void
     */
    public function run()
    {
        DB::connection('quotes')->table('anz_other_wheels_base_rates')->truncate();

        DB::connection('quotes')->table('anz_other_wheels_base_rates')->insert([
            [
                'category' => 'Truck',

                'amount_financed_from' => '150000',

                'amount_financed_to' => 'plus',

                'age' => 'New to 3 Years Old',

                'rate' => 3.00,
            ],

            [
                'category' => 'Truck',

                'amount_financed_from' => '150000',

                'amount_financed_to' => 'plus',

                'age' => '4 - 8 Years Old',

                'rate' => 7.15,
            ],

            [
                'category' => 'Truck',

                'amount_financed_from' => '150000',

                'amount_financed_to' => 'plus',

                'age' => 'Over 8 Years Old',

                'rate' => 8.95,
            ],

            [
                'category' => 'Truck',

                'amount_financed_from' => '100000',

                'amount_financed_to' => '149999',

                'age' => 'New to 3 Years Old',

                'rate' => 3.00,
            ],

            [
                'category' => 'Truck',

                'amount_financed_from' => '100000',

                'amount_financed_to' => '149999',

                'age' => '4 - 8 Years Old',

                'rate' => 7.15,
            ],

            [
                'category' => 'Truck',

                'amount_financed_from' => '100000',

                'amount_financed_to' => '149999',

                'age' => 'Over 8 Years Old',

                'rate' => 8.95,
            ],

            [
                'category' => 'Truck',

                'amount_financed_from' => '60000',

                'amount_financed_to' => '99999',

                'age' => 'New to 3 Years Old',

                'rate' => 3.00,
            ],

            [
                'category' => 'Truck',

                'amount_financed_from' => '60000',

                'amount_financed_to' => '99999',

                'age' => '4 - 8 Years Old',

                'rate' => 7.45,
            ],

            [
                'category' => 'Truck',

                'amount_financed_from' => '60000',

                'amount_financed_to' => '99999',

                'age' => 'Over 8 Years Old',

                'rate' => 9.45,
            ],

            [
                'category' => 'Truck',

                'amount_financed_from' => '20000',

                'amount_financed_to' => '59999',

                'age' => 'New to 3 Years Old',

                'rate' => 4.64,
            ],

            [
                'category' => 'Truck',

                'amount_financed_from' => '20000',

                'amount_financed_to' => '59999',

                'age' => '4 - 8 Years Old',

                'rate' => 7.95,
            ],

            [
                'category' => 'Truck',

                'amount_financed_from' => '20000',

                'amount_financed_to' => '59999',

                'age' => 'Over 8 Years Old',

                'rate' => 9.95,
            ],

            [
                'category' => 'Truck',

                'amount_financed_from' => '10000',

                'amount_financed_to' => '19999',

                'age' => 'New to 3 Years Old',

                'rate' => 7.44,
            ],

            [
                'category' => 'Truck',

                'amount_financed_from' => '10000',

                'amount_financed_to' => '19999',

                'age' => '4 - 8 Years Old',

                'rate' => 10.95,
            ],

            [
                'category' => 'Truck',

                'amount_financed_from' => '10000',

                'amount_financed_to' => '19999',

                'age' => 'Over 8 Years Old',

                'rate' => 11.45,
            ],

            [
                'category' => 'Equipment',

                'amount_financed_from' => '60000',

                'amount_financed_to' => 'plus',

                'age' => 'New',

                'rate' => 5.10,
            ],

            [
                'category' => 'Equipment',

                'amount_financed_from' => '60000',

                'amount_financed_to' => 'plus',

                'age' => 'Up to 5 Years Old',

                'rate' => 7.60,
            ],

            [
                'category' => 'Equipment',

                'amount_financed_from' => '60000',

                'amount_financed_to' => 'plus',

                'age' => 'Over 5 Years Old',

                'rate' => 9.90,
            ],

            [
                'category' => 'Equipment',

                'amount_financed_from' => '20000',

                'amount_financed_to' => '59999',

                'age' => 'New',

                'rate' => 5.10,
            ],

            [
                'category' => 'Equipment',

                'amount_financed_from' => '20000',

                'amount_financed_to' => '59999',

                'age' => 'Up to 5 Years Old',

                'rate' => 7.60,
            ],

            [
                'category' => 'Equipment',

                'amount_financed_from' => '20000',

                'amount_financed_to' => '59999',

                'age' => 'Over 5 Years Old',

                'rate' => 9.90,
            ],

            [
                'category' => 'Equipment',

                'amount_financed_from' => '10000',

                'amount_financed_to' => '19999',

                'age' => 'New',

                'rate' => 8.45,
            ],

            [
                'category' => 'Equipment',

                'amount_financed_from' => '10000',

                'amount_financed_to' => '19999',

                'age' => 'Up to 5 Years Old',

                'rate' => 10.90,
            ],

            [
                'category' => 'Equipment',

                'amount_financed_from' => '10000',

                'amount_financed_to' => '19999',

                'age' => 'Over 5 Years Old',

                'rate' => 12.40,
            ],

            [
                'category' => 'Leisure',

                'amount_financed_from' => '60000',

                'amount_financed_to' => 'plus',

                'age' => 'New to 1 Year Old',

                'rate' => 5.95,
            ],

            [
                'category' => 'Leisure',

                'amount_financed_from' => '60000',

                'amount_financed_to' => 'plus',

                'age' => '2 to 5 Years Old',

                'rate' => 9.20,
            ],

            [
                'category' => 'Leisure',

                'amount_financed_from' => '60000',

                'amount_financed_to' => 'plus',

                'age' => 'Over 5 Years Old',

                'rate' => 13.00,
            ],

            [
                'category' => 'Leisure',

                'amount_financed_from' => '20000',

                'amount_financed_to' => '59999',

                'age' => 'New to 1 Year Old',

                'rate' => 5.95,
            ],

            [
                'category' => 'Leisure',

                'amount_financed_from' => '20000',

                'amount_financed_to' => '59999',

                'age' => '2 to 5 Years Old',

                'rate' => 9.20,
            ],

            [
                'category' => 'Leisure',

                'amount_financed_from' => '20000',

                'amount_financed_to' => '59999',

                'age' => 'Over 5 Years Old',

                'rate' => 13.00,
            ],

            [
                'category' => 'Leisure',

                'amount_financed_from' => '10000',

                'amount_financed_to' => '19999',

                'age' => 'New to 1 Year Old',

                'rate' => 8.95,
            ],

            [
                'category' => 'Leisure',

                'amount_financed_from' => '10000',

                'amount_financed_to' => '19999',

                'age' => '2 to 5 Years Old',

                'rate' => 11.50,
            ],

            [
                'category' => 'Leisure',

                'amount_financed_from' => '10000',

                'amount_financed_to' => '19999',

                'age' => 'Over 5 Years Old',

                'rate' => 15.50,
            ],
        ]);
    }
}
