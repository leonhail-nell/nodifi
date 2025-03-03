<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AMMFAllowableResidualsTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('ammf_allowable_residuals')->truncate();
        DB::connection('quotes')->table('ammf_allowable_residuals')->insert([
            [
                'term' => '24',
                'type' => 'Marine New',
                'residual' => '50',
            ],
            [
                'term' => '36',
                'type' => 'Marine New',
                'residual' => '45',
            ],
            [
                'term' => '48',
                'type' => 'Marine New',
                'residual' => '40',
            ],
            [
                'term' => '60',
                'type' => 'Marine New',
                'residual' => '35',
            ],
            [
                'term' => '24',
                'type' => 'Marine Used',
                'residual' => '40',
            ],
            [
                'term' => '36',
                'type' => 'Marine Used',
                'residual' => '35',
            ],
            [
                'term' => '48',
                'type' => 'Marine Used',
                'residual' => '30',
            ],
            [
                'term' => '60',
                'type' => 'Marine Used',
                'residual' => '25',
            ],
            [
                'term' => '24',
                'type' => 'Bikes',
                'residual' => '45',
            ],
            [
                'term' => '36',
                'type' => 'Bikes',
                'residual' => '40',
            ],
            [
                'term' => '48',
                'type' => 'Bikes',
                'residual' => '35',
            ],
            [
                'term' => '60',
                'type' => 'Bikes',
                'residual' => '25',
            ],
        ]);
    }
}
