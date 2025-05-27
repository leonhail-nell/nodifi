<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;

class ANZEdgeAllowableResidualsTableSeeder extends Seeder
{
    public function run()
    {
        $now = Date::now();
        DB::connection('quotes')->table('anz_edge_allowable_residuals')->truncate();
        DB::connection('quotes')->table('anz_edge_allowable_residuals')->insert([
            [
                'age' => 'New to <= 3 years',
                'term' => '12',
                'residual' => '0.6',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'age' => 'New to <= 3 years',
                'term' => '24',
                'residual' => '0.55',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'age' => 'New to <= 3 years',
                'term' => '36',
                'residual' => '0.50',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'age' => 'New to <= 3 years',
                'term' => '48',
                'residual' => '0.40',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'age' => 'New to <= 3 years',
                'term' => '60',
                'residual' => '0.30',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'age' => 'New to <= 3 years',
                'term' => '>60',
                'residual' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'age' => '> 3 years to <= 7 years',
                'term' => '12',
                'residual' => '0.50',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'age' => '> 3 years to <= 7 years',
                'term' => '24',
                'residual' => '0.40',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'age' => '> 3 years to <= 7 years',
                'term' => '36',
                'residual' => '0.30',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'age' => '> 3 years to <= 7 years',
                'term' => '48',
                'residual' => '0.15',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'age' => '> 3 years to <= 7 years',
                'term' => '60',
                'residual' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'age' => '> 3 years to <= 7 years',
                'term' => '>60',
                'residual' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
