<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AutopayAllowableResidualsTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('autopay_allowable_residuals')->truncate();
        DB::connection('quotes')->table('autopay_allowable_residuals')->insert([
            [
                'years' => '3',
                'age' => 'New',
                'rate' => 40,
            ],
            [
                'years' => '4',
                'age' => 'New',
                'rate' => 35,
            ],
            [
                'years' => '5',
                'age' => 'New',
                'rate' => 30,
            ],
            [
                'years' => '6',
                'age' => 'New',
                'rate' => 25,
            ],
            [
                'years' => '7',
                'age' => 'New',
                'rate' => 25,
            ],
            [
                'years' => '3',
                'age' => '0-3',
                'rate' => 30,
            ],
            [
                'years' => '4',
                'age' => '0-3',
                'rate' => 25,
            ],
            [
                'years' => '5',
                'age' => '0-3',
                'rate' => 20,
            ],
            [
                'years' => '6',
                'age' => '0-3',
                'rate' => 15,
            ],
            [
                'years' => '7',
                'age' => '0-3',
                'rate' => 15,
            ],
            [
                'years' => '3',
                'age' => '4',
                'rate' => 30,
            ],
            [
                'years' => '4',
                'age' => '4',
                'rate' => 25,
            ],
            [
                'years' => '5',
                'age' => '4',
                'rate' => 20,
            ],
            [
                'years' => '6',
                'age' => '4',
                'rate' => 15,
            ],
            [
                'years' => '7',
                'age' => '4',
                'rate' => 0,
            ],
            [
                'years' => '3',
                'age' => '5',
                'rate' => 30,
            ],
            [
                'years' => '4',
                'age' => '5',
                'rate' => 25,
            ],
            [
                'years' => '5',
                'age' => '5',
                'rate' => 20,
            ],
            [
                'years' => '6',
                'age' => '5',
                'rate' => 0,
            ],
            [
                'years' => '7',
                'age' => '5',
                'rate' => 0,
            ],
            [
                'years' => '3',
                'age' => '6',
                'rate' => 20,
            ],
            [
                'years' => '4',
                'age' => '6',
                'rate' => 10,
            ],
            [
                'years' => '5',
                'age' => '6',
                'rate' => 20,
            ],
            [
                'years' => '6',
                'age' => '6',
                'rate' => 0,
            ],
            [
                'years' => '7',
                'age' => '6',
                'rate' => 0,
            ],
            [
                'years' => '3',
                'age' => '7',
                'rate' => 20,
            ],
            [
                'years' => '4',
                'age' => '7',
                'rate' => 0,
            ],
            [
                'years' => '5',
                'age' => '7',
                'rate' => 0,
            ],
            [
                'years' => '6',
                'age' => '7',
                'rate' => 0,
            ],
            [
                'years' => '7',
                'age' => '7',
                'rate' => 0,
            ],
            [
                'years' => '3',
                'age' => '8+',
                'rate' => 0,
            ],
            [
                'years' => '4',
                'age' => '8+',
                'rate' => 0,
            ],
            [
                'years' => '5',
                'age' => '8+',
                'rate' => 0,
            ],
            [
                'years' => '6',
                'age' => '8+',
                'rate' => 0,
            ],
            [
                'years' => '7',
                'age' => '8+',
                'rate' => 0,
            ],
        ]);
    }
}
