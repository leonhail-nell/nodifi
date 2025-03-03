<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResimacResidualGuidelinesTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('resimac_residual_guidelines')->truncate();
        DB::connection('quotes')->table('resimac_residual_guidelines')->insert([
            [
                'row' => 1,
                'term' => 12,
                'percentage' => 0,
            ],
            [
                'row' => 1,
                'term' => 24,
                'percentage' => 0,
            ],
            [
                'row' => 1,
                'term' => 36,
                'percentage' => 50,
            ],
            [
                'row' => 1,
                'term' => 48,
                'percentage' => 45,
            ],
            [
                'row' => 1,
                'term' => 60,
                'percentage' => 40,
            ],

            [
                'row' => 2,
                'term' => 12,
                'percentage' => 0,
            ],
            [
                'row' => 2,
                'term' => 24,
                'percentage' => 0,
            ],
            [
                'row' => 2,
                'term' => 36,
                'percentage' => 40,
            ],
            [
                'row' => 2,
                'term' => 48,
                'percentage' => 35,
            ],
            [
                'row' => 2,
                'term' => 60,
                'percentage' => 30,
            ],
        ]);
    }
}
