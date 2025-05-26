<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DynamoneyAllowableBalloonSeeder extends Seeder
{
    public function run()
    {
        DB::table('dynamoney_allowable_balloon')->truncate();
        DB::table('dynamoney_allowable_balloon')->insert([
            [
                'row' => 'Tier 1',
                'column' => '24',
                'rate' => 0.5,
            ],
            [
                'row' => 'Tier 1',
                'column' => '36',
                'rate' => 0.4,
            ],
            [
                'row' => 'Tier 1',
                'column' => '48',
                'rate' => 0.35,
            ],
            [
                'row' => 'Tier 1',
                'column' => '60',
                'rate' => 0.3,
            ],
            [
                'row' => 'Tier 1',
                'column' => '72',
                'rate' => 0,
            ],
            [
                'row' => 'Tier 1',
                'column' => '84',
                'rate' => 0,
            ],

            [
                'row' => 'Tier 2',
                'column' => '24',
                'rate' => 0.5,
            ],
            [
                'row' => 'Tier 2',
                'column' => '36',
                'rate' => 0.4,
            ],
            [
                'row' => 'Tier 2',
                'column' => '48',
                'rate' => 0.35,
            ],
            [
                'row' => 'Tier 2',
                'column' => '60',
                'rate' => 0.3,
            ],
            [
                'row' => 'Tier 2',
                'column' => '72',
                'rate' => 0,
            ],
            [
                'row' => 'Tier 2',
                'column' => '84',
                'rate' => 0,
            ],

            [
                'row' => 'Tier 3',
                'column' => '24',
                'rate' => 0.2,
            ],
            [
                'row' => 'Tier 3',
                'column' => '36',
                'rate' => 0.1,
            ],
            [
                'row' => 'Tier 3',
                'column' => '48',
                'rate' => 0.1,
            ],
            [
                'row' => 'Tier 3',
                'column' => '60',
                'rate' => 0,
            ],
            [
                'row' => 'Tier 3',
                'column' => '72',
                'rate' => 0,
            ],
            [
                'row' => 'Tier 3',
                'column' => '84',
                'rate' => 0,
            ],

            [
                'row' => 'Tier 4',
                'column' => '24',
                'rate' => 0,
            ],
            [
                'row' => 'Tier 4',
                'column' => '36',
                'rate' => 0,
            ],
            [
                'row' => 'Tier 4',
                'column' => '48',
                'rate' => 0,
            ],
            [
                'row' => 'Tier 4',
                'column' => '60',
                'rate' => 0,
            ],
            [
                'row' => 'Tier 4',
                'column' => '72',
                'rate' => 0,
            ],
            [
                'row' => 'Tier 4',
                'column' => '84',
                'rate' => 0,
            ],
        ]);
    }
}
