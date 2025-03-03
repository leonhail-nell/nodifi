<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SelfcoLeasingAgeChartTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('selfco_age_chart')->truncate();
        DB::connection('quotes')->table('selfco_age_chart')->insert([
            [
                'age' => 'New',
                'term' => '24',
                'rate' => 50,
            ],
            [
                'age' => 'New',
                'term' => '36',
                'rate' => 40,
            ],
            [
                'age' => 'New',
                'term' => '48',
                'rate' => 40,
            ],
            [
                'age' => 'New',
                'term' => '60',
                'rate' => 30,
            ],
            [
                'age' => 'New',
                'term' => '72',
                'rate' => 25,
            ],
            [
                'age' => '1 year',
                'term' => '24',
                'rate' => 50,
            ],
            [
                'age' => '1 year',
                'term' => '36',
                'rate' => 40,
            ],
            [
                'age' => '1 year',
                'term' => '48',
                'rate' => 40,
            ],
            [
                'age' => '1 year',
                'term' => '60',
                'rate' => 30,
            ],
            [
                'age' => '1 year',
                'term' => '72',
                'rate' => 25,
            ],
            [
                'age' => '2 years',
                'term' => '24',
                'rate' => 40,
            ],
            [
                'age' => '2 years',
                'term' => '36',
                'rate' => 35,
            ],
            [
                'age' => '2 years',
                'term' => '48',
                'rate' => 35,
            ],
            [
                'age' => '2 years',
                'term' => '60',
                'rate' => 30,
            ],
            [
                'age' => '2 years',
                'term' => '72',
                'rate' => 25,
            ],
            [
                'age' => '3 years',
                'term' => '24',
                'rate' => 35,
            ],
            [
                'age' => '3 years',
                'term' => '36',
                'rate' => 30,
            ],
            [
                'age' => '3 years',
                'term' => '48',
                'rate' => 30,
            ],
            [
                'age' => '3 years',
                'term' => '60',
                'rate' => 25,
            ],
            [
                'age' => '3 years',
                'term' => '72',
                'rate' => 20,
            ],
            [
                'age' => '4 years',
                'term' => '24',
                'rate' => 35,
            ],
            [
                'age' => '4 years',
                'term' => '36',
                'rate' => 30,
            ],
            [
                'age' => '4 years',
                'term' => '48',
                'rate' => 30,
            ],
            [
                'age' => '4 years',
                'term' => '60',
                'rate' => 25,
            ],
            [
                'age' => '4 years',
                'term' => '72',
                'rate' => 20,
            ],
            [
                'age' => '5 years',
                'term' => '24',
                'rate' => 30,
            ],
            [
                'age' => '5 years',
                'term' => '36',
                'rate' => 25,
            ],
            [
                'age' => '5 years',
                'term' => '48',
                'rate' => 20,
            ],
            [
                'age' => '5 years',
                'term' => '60',
                'rate' => 20,
            ],
            [
                'age' => '5 years',
                'term' => '72',
                'rate' => 15,
            ],
        ]);
    }
}
