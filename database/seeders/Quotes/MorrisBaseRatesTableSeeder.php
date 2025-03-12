<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MorrisBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('morris_base_rates')->truncate();
        DB::table('morris_base_rates')->insert([
            [
                'product' => 'Streamline',
                'rate' => 18.95,
            ],
            [
                'product' => 'Primary',
                'rate' => 16.95,
            ],
            [
                'product' => 'Primary Plus',
                'rate' => 14.95,
            ],
            [
                'product' => 'Premium',
                'rate' => 15.95,
            ],
        ]);
    }
}
