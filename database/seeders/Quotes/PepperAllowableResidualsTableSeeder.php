<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PepperAllowableResidualsTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('pepper_allowable_residuals')->truncate();
        DB::connection('quotes')->table('pepper_allowable_residuals')->insert([
            // PEPPER ALLOWABLE RESIDUALS 1503544975
            [
                'age' => '1 Year',
                'term' => '12',
                'residual' => '0.50',
                'notes' => '',
            ],
            [
                'age' => '1 Year',
                'term' => '24',
                'residual' => '0.50',
                'notes' => '',
            ],
            [
                'age' => '1 Year',
                'term' => '36',
                'residual' => '0.45',
                'notes' => '',
            ],
            [
                'age' => '1 Year',
                'term' => '48',
                'residual' => '0.40',
                'notes' => '',
            ],
            [
                'age' => '1 Year',
                'term' => '60',
                'residual' => '0.35',
                'notes' => '',
            ],
            [
                'age' => '1 Year',
                'term' => '>60',
                'residual' => '0',
                'notes' => '',
            ],
            [
                'age' => '2 to 3 Years',
                'term' => '12',
                'residual' => '0.45',
                'notes' => '',
            ],
            [
                'age' => '2 to 3 Years',
                'term' => '24',
                'residual' => '0.40',
                'notes' => '',
            ],
            [
                'age' => '2 to 3 Years',
                'term' => '36',
                'residual' => '0.35',
                'notes' => '',
            ],
            [
                'age' => '2 to 3 Years',
                'term' => '48',
                'residual' => '0.30',
                'notes' => '',
            ],
            [
                'age' => '2 to 3 Years',
                'term' => '60',
                'residual' => '0.25',
                'notes' => '',
            ],
            [
                'age' => '2 to 3 Years',
                'term' => '>60',
                'residual' => '0',
                'notes' => '',
            ],
            [
                'age' => '4 to 5 Years',
                'term' => '12',
                'residual' => '0.35',
                'notes' => '',
            ],
            [
                'age' => '4 to 5 Years',
                'term' => '24',
                'residual' => '0.30',
                'notes' => '',
            ],
            [
                'age' => '4 to 5 Years',
                'term' => '36',
                'residual' => '0.25',
                'notes' => '',
            ],
            [
                'age' => '4 to 5 Years',
                'term' => '48',
                'residual' => '0.10',
                'notes' => '',
            ],
            [
                'age' => '4 to 5 Years',
                'term' => '60',
                'residual' => '0.10',
                'notes' => '',
            ],
            [
                'age' => '4 to 5 Years',
                'term' => '>60',
                'residual' => '0',
                'notes' => '',
            ],
        ]);
    }
}
