<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ANZOtherWheelsAllowableResidualsTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('anz_other_wheels_allowable_residuals')->truncate();
        DB::connection('quotes')->table('anz_other_wheels_allowable_residuals')->insert([
            [
                'age' => 'New to <= 3 years',
                'term' => '12',
                'residual' => '0.6',
            ],
            [
                'age' => 'New to <= 3 years',
                'term' => '24',
                'residual' => '0.55',
            ],
            [
                'age' => 'New to <= 3 years',
                'term' => '36',
                'residual' => '0.50',
            ],
            [
                'age' => 'New to <= 3 years',
                'term' => '48',
                'residual' => '0.40',
            ],
            [
                'age' => 'New to <= 3 years',
                'term' => '60',
                'residual' => '0.30',
            ],
            [
                'age' => 'New to <= 3 years',
                'term' => '>60',
                'residual' => '0',
            ],
            [
                'age' => '> 3 years to <= 7 years',
                'term' => '12',
                'residual' => '0.50',
            ],
            [
                'age' => '> 3 years to <= 7 years',
                'term' => '24',
                'residual' => '0.40',
            ],
            [
                'age' => '> 3 years to <= 7 years',
                'term' => '36',
                'residual' => '0.30',
            ],
            [
                'age' => '> 3 years to <= 7 years',
                'term' => '48',
                'residual' => '0.15',
            ],
            [
                'age' => '> 3 years to <= 7 years',
                'term' => '60',
                'residual' => '0',
            ],
            [
                'age' => '> 3 years to <= 7 years',
                'term' => '>60',
                'residual' => '0',
            ],
        ]);
    }
}
