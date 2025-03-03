<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PepperConsumerAllowableResidualsTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('pepper_consumer_allowable_residuals')->truncate();
        DB::connection('quotes')->table('pepper_consumer_allowable_residuals')->insert([
            // Motor Vehicle
            [
                'age' => '1 Year',
                'term' => '12',
                'residual' => '.50',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '1 Year',
                'term' => '24',
                'residual' => '.50',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '1 Year',
                'term' => '36',
                'residual' => '.45',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '1 Year',
                'term' => '48',
                'residual' => '.40',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '1 Year',
                'term' => '60',
                'residual' => '.35',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '1 Year',
                'term' => '>60',
                'residual' => '0',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '2 to 3 Years',
                'term' => '12',
                'residual' => '.40',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '2 to 3 Years',
                'term' => '24',
                'residual' => '.40',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '2 to 3 Years',
                'term' => '36',
                'residual' => '.35',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '2 to 3 Years',
                'term' => '48',
                'residual' => '.30',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '2 to 3 Years',
                'term' => '60',
                'residual' => '.25',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '2 to 3 Years',
                'term' => '>60',
                'residual' => '0',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '4 to 5 years',
                'term' => '12',
                'residual' => '.30',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '4 to 5 years',
                'term' => '24',
                'residual' => '.30',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '4 to 5 years',
                'term' => '36',
                'residual' => '.25',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '4 to 5 years',
                'term' => '48',
                'residual' => '.10',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '4 to 5 years',
                'term' => '60',
                'residual' => '.10',
                'asset_type' => 'Motor Vehicle',
            ],
            [
                'age' => '4 to 5 years',
                'term' => '>60',
                'residual' => '0',
                'asset_type' => 'Motor Vehicle',
            ],

            // Motor Bike
            [
                'age' => 'New',
                'term' => '12',
                'residual' => '.50',
                'asset_type' => 'Motor Bikes',
            ],
            [
                'age' => 'New',
                'term' => '24',
                'residual' => '.50',
                'asset_type' => 'Motor Bikes',
            ],
            [
                'age' => 'New',
                'term' => '36',
                'residual' => '.45',
                'asset_type' => 'Motor Bikes',
            ],
            [
                'age' => 'New',
                'term' => '48',
                'residual' => '.45',
                'asset_type' => 'Motor Bikes',
            ],
            [
                'age' => 'New',
                'term' => '60',
                'residual' => '.40',
                'asset_type' => 'Motor Bikes',
            ],
            [
                'age' => 'New',
                'term' => '>60',
                'residual' => '0',
                'asset_type' => 'Motor Bikes',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '12',
                'residual' => '.30',
                'asset_type' => 'Motor Bikes',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '24',
                'residual' => '.30',
                'asset_type' => 'Motor Bikes',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '36',
                'residual' => '.25',
                'asset_type' => 'Motor Bikes',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '48',
                'residual' => '.25',
                'asset_type' => 'Motor Bikes',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '60',
                'residual' => '.20',
                'asset_type' => 'Motor Bikes',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '>60',
                'residual' => '0',
                'asset_type' => 'Motor Vehicle',
            ],

            // Trail Bikes
            [
                'age' => 'New',
                'term' => '12',
                'residual' => '.20',
                'asset_type' => 'Trail Bikes',
            ],
            [
                'age' => 'New',
                'term' => '24',
                'residual' => '.20',
                'asset_type' => 'Trail Bikes',
            ],
            [
                'age' => 'New',
                'term' => '36',
                'residual' => '.15',
                'asset_type' => 'Trail Bikes',
            ],
            [
                'age' => 'New',
                'term' => '48',
                'residual' => '.15',
                'asset_type' => 'Trail Bikes',
            ],
            [
                'age' => 'New',
                'term' => '60',
                'residual' => '.10',
                'asset_type' => 'Trail Bikes',
            ],
            [
                'age' => 'New',
                'term' => '>60',
                'residual' => '0',
                'asset_type' => 'Trail Bikes',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '12',
                'residual' => '0',
                'asset_type' => 'Trail Bikes',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '24',
                'residual' => '0',
                'asset_type' => 'Trail Bikes',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '36',
                'residual' => '0',
                'asset_type' => 'Trail Bikes',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '48',
                'residual' => '0',
                'asset_type' => 'Trail Bikes',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '60',
                'residual' => '0',
                'asset_type' => 'Trail Bikes',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '>60',
                'residual' => '0',
                'asset_type' => 'Trail Vehicle',
            ],

            // Caravan and Marine
            [
                'age' => 'New',
                'term' => '12',
                'residual' => '.35',
                'asset_type' => 'Caravan and Marine',
            ],
            [
                'age' => 'New',
                'term' => '24',
                'residual' => '.35',
                'asset_type' => 'Caravan and Marine',
            ],
            [
                'age' => 'New',
                'term' => '36',
                'residual' => '.30',
                'asset_type' => 'Caravan and Marine',
            ],
            [
                'age' => 'New',
                'term' => '48',
                'residual' => '.30',
                'asset_type' => 'Caravan and Marine',
            ],
            [
                'age' => 'New',
                'term' => '60',
                'residual' => '.20',
                'asset_type' => 'Caravan and Marine',
            ],
            [
                'age' => 'New',
                'term' => '>60',
                'residual' => '0',
                'asset_type' => 'Caravan and Marine',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '12',
                'residual' => '20',
                'asset_type' => 'Caravan and Marine',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '24',
                'residual' => '20',
                'asset_type' => 'Caravan and Marine',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '36',
                'residual' => '15',
                'asset_type' => 'Caravan and Marine',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '48',
                'residual' => '15',
                'asset_type' => 'Caravan and Marine',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '60',
                'residual' => '10',
                'asset_type' => 'Caravan and Marine',
            ],
            [
                'age' => '1 to 3 Years',
                'term' => '>60',
                'residual' => '0',
                'asset_type' => 'Caravan and Marine',
            ],
        ]);
    }
}
