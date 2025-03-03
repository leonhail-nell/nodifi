<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FirstMacAllowableResidualsTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('firstmac_allowable_residuals')->truncate();
        DB::connection('quotes')->table('firstmac_allowable_residuals')->insert([
            [
                'type' => 'New Assets',
                'term' => '12',
                'residual' => '0',
            ],
            [
                'type' => 'New Assets',
                'term' => '24',
                'residual' => '0',
            ],
            [
                'type' => 'New Assets',
                'term' => '36',
                'residual' => '0.5',
            ],
            [
                'type' => 'New Assets',
                'term' => '48',
                'residual' => '0.4',
            ],
            [
                'type' => 'New Assets',
                'term' => '60',
                'residual' => '0.3',
            ],
            [
                'type' => 'New Assets',
                'term' => '>60',
                'residual' => '0',
            ],
            [
                'type' => 'Used Assets',
                'term' => '12',
                'residual' => '0',
            ],
            [
                'type' => 'Used Assets',
                'term' => '24',
                'residual' => '0',
            ],
            [
                'type' => 'Used Assets',
                'term' => '36',
                'residual' => '0.4',
            ],
            [
                'type' => 'Used Assets',
                'term' => '48',
                'residual' => '0.3',
            ],
            [
                'type' => 'Used Assets',
                'term' => '60',
                'residual' => '0.2',
            ],
            [
                'type' => 'Used Assets',
                'term' => '>60',
                'residual' => '0',
            ],
        ]);
    }
}
