<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CapitalAllowableResidualsTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('capital_allowable_residuals')->truncate();
        DB::connection('quotes')->table('capital_allowable_residuals')->insert([
            [
                'type' => 'Motor Vehicles',
                'asset_age' => '0-3',
                'term' => '24',
                'residual' => '0.5',
            ],
            [
                'type' => 'Motor Vehicles',
                'asset_age' => '0-3',
                'term' => '36',
                'residual' => '0.5',
            ],
            [
                'type' => 'Motor Vehicles',
                'asset_age' => '0-3',
                'term' => '48',
                'residual' => '0.4',
            ],
            [
                'type' => 'Motor Vehicles',
                'asset_age' => '0-3',
                'term' => '60',
                'residual' => '0.35',
            ],
            [
                'type' => 'Motor Vehicles',
                'asset_age' => '3-6',
                'term' => '24',
                'residual' => '0.5',
            ],
            [
                'type' => 'Motor Vehicles',
                'asset_age' => '3-6',
                'term' => '36',
                'residual' => '0.3',
            ],
            [
                'type' => 'Motor Vehicles',
                'asset_age' => '3-6',
                'term' => '48',
                'residual' => '0.3',
            ],
            [
                'type' => 'Motor Vehicles',
                'asset_age' => '3-6',
                'term' => '60',
                'residual' => '0.3',
            ],
            [
                'type' => 'Motor Vehicles',
                'asset_age' => '>6',
                'term' => '24',
                'residual' => '0',
            ],
            [
                'type' => 'Motor Vehicles',
                'asset_age' => '>6',
                'term' => '36',
                'residual' => '0',
            ],
            [
                'type' => 'Motor Vehicles',
                'asset_age' => '>6',
                'term' => '48',
                'residual' => '0',
            ],
            [
                'type' => 'Motor Vehicles',
                'asset_age' => '>6',
                'term' => '60',
                'residual' => '0',
            ],
            [
                'type' => 'Primary Assets',
                'asset_age' => '0-3',
                'term' => '24',
                'residual' => '0.5',
            ],
            [
                'type' => 'Primary Assets',
                'asset_age' => '0-3',
                'term' => '36',
                'residual' => '0.5',
            ],
            [
                'type' => 'Primary Assets',
                'asset_age' => '0-3',
                'term' => '48',
                'residual' => '0.4',
            ],
            [
                'type' => 'Primary Assets',
                'asset_age' => '0-3',
                'term' => '60',
                'residual' => '0.3',
            ],
            [
                'type' => 'Primary Assets',
                'asset_age' => '3-6',
                'term' => '24',
                'residual' => '0.3',
            ],
            [
                'type' => 'Primary Assets',
                'asset_age' => '3-6',
                'term' => '48',
                'residual' => '0.2',
            ],
            [
                'type' => 'Primary Assets',
                'asset_age' => '3-6',
                'term' => '36',
                'residual' => '0',
            ],
            [
                'type' => 'Primary Assets',
                'asset_age' => '3-6',
                'term' => '60',
                'residual' => '0',
            ],
            [
                'type' => 'Primary Assets',
                'asset_age' => '>6',
                'term' => '24',
                'residual' => '0',
            ],
            [
                'type' => 'Primary Assets',
                'asset_age' => '>6',
                'term' => '36',
                'residual' => '0',
            ],
            [
                'type' => 'Primary Assets',
                'asset_age' => '>6',
                'term' => '48',
                'residual' => '0',
            ],
            [
                'type' => 'Primary Assets',
                'asset_age' => '>6',
                'term' => '60',
                'residual' => '0',
            ],
            [
                'type' => 'Secondary Assets',
                'asset_age' => '0-3',
                'term' => '24',
                'residual' => '0.3',
            ],
            [
                'type' => 'Secondary Assets',
                'asset_age' => '0-3',
                'term' => '36',
                'residual' => '0.2',
            ],
            [
                'type' => 'Secondary Assets',
                'asset_age' => '0-3',
                'term' => '48',
                'residual' => '0',
            ],
            [
                'type' => 'Secondary Assets',
                'asset_age' => '0-3',
                'term' => '60',
                'residual' => '0',
            ],
            [
                'type' => 'Secondary Assets',
                'asset_age' => '>3',
                'term' => '24',
                'residual' => '0',
            ],
            [
                'type' => 'Secondary Assets',
                'asset_age' => '>3',
                'term' => '36',
                'residual' => '0',
            ],
            [
                'type' => 'Secondary Assets',
                'asset_age' => '>3',
                'term' => '48',
                'residual' => '0',
            ],
            [
                'type' => 'Secondary Assets',
                'asset_age' => '>3',
                'term' => '60',
                'residual' => '0',
            ],
        ]);
    }
}
