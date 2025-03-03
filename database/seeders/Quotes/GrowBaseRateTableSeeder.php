<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GrowBaseRateTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('grow_base_rates')->truncate();
        DB::connection('quotes')->table('grow_base_rates')->insert([
            [
                'category' => 'Tier 1',
                'type' => null,
                'term' => 'New',
                'rate' => 7.75,
            ],
            [
                'category' => 'Tier 1',
                'type' => null,
                'term' => 'Used',
                'rate' => 7.85,
            ],
            [
                'category' => 'Tier 2',
                'type' => null,
                'term' => 'New',
                'rate' => 7.85,
            ],
            [
                'category' => 'Tier 2',
                'type' => null,
                'term' => 'Used',
                'rate' => 7.95,
            ],
            [
                'category' => 'Tier 3 and 4',
                'type' => 'Tier 3',
                'term' => 'New',
                'rate' => 9.25,
            ],
            [
                'category' => 'Tier 3 and 4',
                'type' => 'Tier 3',
                'term' => 'Used',
                'rate' => 10.75,
            ],
            [
                'category' => 'Tier 3 and 4',
                'type' => 'Tier 4',
                'term' => 'New',
                'rate' => 11.50,
            ],
            [
                'category' => 'Tier 3 and 4',
                'type' => 'Tier 4',
                'term' => 'Used',
                'rate' => 12.95,
            ],
        ]);
    }
}
