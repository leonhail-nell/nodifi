<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PepperResidualGuidelinesCommercialAssetSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('pepper_residual_guidelines_commercial_assets')->truncate();
        DB::connection('quotes')->table('pepper_residual_guidelines_commercial_assets')->insert([
            [
                'age' => 'Trailers, Rigid Trucks, Buses, Agri, Forklift',
                'term' => '12',
                'residual' => '0',
                'notes' => '',
            ],
            [
                'age' => 'Trailers, Rigid Trucks, Buses, Agri, Forklift',
                'term' => '24',
                'residual' => '0.50',
                'notes' => '',
            ],
            [
                'age' => 'Trailers, Rigid Trucks, Buses, Agri, Forklift',
                'term' => '36',
                'residual' => '0.40',
                'notes' => '',
            ],
            [
                'age' => 'Trailers, Rigid Trucks, Buses, Agri, Forklift',
                'term' => '48',
                'residual' => '0.30',
                'notes' => '',
            ],
            [
                'age' => 'Trailers, Rigid Trucks, Buses, Agri, Forklift',
                'term' => '60',
                'residual' => '0.30',
                'notes' => '',
            ],
            [
                'age' => 'Trailers, Rigid Trucks, Buses, Agri, Forklift',
                'term' => '>60',
                'residual' => '0',
                'notes' => '',
            ],
            [
                'age' => 'Yellow Goods',
                'term' => '12',
                'residual' => '0',
                'notes' => '',
            ],
            [
                'age' => 'Yellow Goods',
                'term' => '24',
                'residual' => '0.45',
                'notes' => '',
            ],
            [
                'age' => 'Yellow Goods',
                'term' => '36',
                'residual' => '0.35',
                'notes' => '',
            ],
            [
                'age' => 'Yellow Goods',
                'term' => '48',
                'residual' => '0.25',
                'notes' => '',
            ],
            [
                'age' => 'Yellow Goods',
                'term' => '60',
                'residual' => '0.25',
                'notes' => '',
            ],
            [
                'age' => 'Yellow Goods',
                'term' => '>60',
                'residual' => '0',
                'notes' => '',
            ],
            [
                'age' => 'Plant and Equipment',
                'term' => '12',
                'residual' => '0',
                'notes' => '',
            ],
            [
                'age' => 'Plant and Equipment',
                'term' => '24',
                'residual' => '0.20',
                'notes' => '',
            ],
            [
                'age' => 'Plant and Equipment',
                'term' => '36',
                'residual' => '0.10',
                'notes' => '',
            ],
            [
                'age' => 'Plant and Equipment',
                'term' => '48',
                'residual' => '0.05',
                'notes' => '',
            ],
            [
                'age' => 'Plant and Equipment',
                'term' => '60',
                'residual' => '0',
                'notes' => '',
            ],
            [
                'age' => 'Plant and Equipment',
                'term' => '>60',
                'residual' => '0',
                'notes' => '',
            ],
        ]);
    }
}
