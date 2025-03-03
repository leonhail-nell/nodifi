<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlentiAutoMortgageAllowableResidualTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('plenti_auto_mortgage_allowable_residuals')->truncate();
        DB::connection('quotes')->table('plenti_auto_mortgage_allowable_residuals')->insert([
            [
                'type' => 'Motor Vehicles',
                'age' => '12',
                'residual' => 0,
            ],
            [
                'type' => 'Motor Vehicles',
                'age' => '24',
                'residual' => 50,
            ],
            [
                'type' => 'Motor Vehicles',
                'age' => '36',
                'residual' => 50,
            ],
            [
                'type' => 'Motor Vehicles',
                'age' => '48',
                'residual' => 45,
            ],
            [
                'type' => 'Motor Vehicles',
                'age' => '60',
                'residual' => 35,
            ],
            [
                'type' => 'Motor Vehicles',
                'age' => '>60',
                'residual' => 0,
            ],

            [
                'type' => 'All Others',
                'age' => '12',
                'residual' => 0,
            ],
            [
                'type' => 'All Others',
                'age' => '24',
                'residual' => 0,
            ],
            [
                'type' => 'All Others',
                'age' => '36',
                'residual' => 0,
            ],
            [
                'type' => 'All Others',
                'age' => '48',
                'residual' => 0,
            ],
            [
                'type' => 'All Others',
                'age' => '60',
                'residual' => 0,
            ],
            [
                'type' => 'All Others',
                'age' => '>60',
                'residual' => 0,
            ],
        ]);
    }
}
