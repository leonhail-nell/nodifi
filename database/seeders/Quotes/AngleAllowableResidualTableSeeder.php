<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AngleAllowableResidualTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('angle_allowable_residual')->truncate();
        DB::connection('quotes')->table('angle_allowable_residual')->insert([
            [
                'type' => 'All Assets',
                'age' => '12',
                'residual' => 0,
            ],
            [
                'type' => 'All Assets',
                'age' => '24',
                'residual' => 0,
            ],
            [
                'type' => 'All Assets',
                'age' => '36',
                'residual' => 40,
            ],
            [
                'type' => 'All Assets',
                'age' => '48',
                'residual' => 40,
            ],
            [
                'type' => 'All Assets',
                'age' => '60',
                'residual' => 30,
            ],
            [
                'type' => 'All Assets',
                'age' => '>60',
                'residual' => 0,
            ],
        ]);
    }
}
