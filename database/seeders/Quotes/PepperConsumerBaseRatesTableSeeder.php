<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PepperConsumerBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('pepper_consumer_base_rates')->truncate();
        DB::connection('quotes')->table('pepper_consumer_base_rates')->insert([
            [
                'category' => 'Motor Vehicles',
                'tier' => 'A',
                'age' => 'New',
                'rate' => '8.14',
            ],
            [
                'category' => 'Motor Vehicles',
                'tier' => 'A',
                'age' => 'Used 0-5 Yrs',
                'rate' => '8.54',
            ],
            [
                'category' => 'Motor Vehicles',
                'tier' => 'A',
                'age' => 'Used 6-9 Yrs',
                'rate' => '9.99',
            ],
            [
                'category' => 'Motor Vehicles',
                'tier' => 'A',
                'age' => 'Used 10+ Yrs',
                'rate' => '10.99',
            ],
            [
                'category' => 'Motor Vehicles',
                'tier' => 'B',
                'age' => 'New',
                'rate' => '9.24',
            ],
            [
                'category' => 'Motor Vehicles',
                'tier' => 'B',
                'age' => 'Used 0-5 Yrs',
                'rate' => '9.99',
            ],
            [
                'category' => 'Motor Vehicles',
                'tier' => 'B',
                'age' => 'Used 6-9 Yrs',
                'rate' => '11.24',
            ],
            [
                'category' => 'Motor Vehicles',
                'tier' => 'B',
                'age' => 'Used 10+ Yrs',
                'rate' => '11.99',
            ],
            [
                'category' => 'Motor Vehicles',
                'tier' => 'C',
                'age' => 'New',
                'rate' => '11.74',
            ],
            [
                'category' => 'Motor Vehicles',
                'tier' => 'C',
                'age' => 'Used 0-5 Yrs',
                'rate' => '12.49',
            ],
            [
                'category' => 'Motor Vehicles',
                'tier' => 'C',
                'age' => 'Used 6-9 Yrs',
                'rate' => '13.24',
            ],
            [
                'category' => 'Motor Vehicles',
                'tier' => 'C',
                'age' => 'Used 10+ Yrs',
                'rate' => '13.74',
            ],
            [
                'category' => 'Marine and Motorbikes',
                'tier' => 'A',
                'age' => 'New',
                'rate' => '8.54',
            ],
            [
                'category' => 'Marine and Motorbikes',
                'tier' => 'A',
                'age' => 'Used 0-5 Yrs',
                'rate' => '9.04',
            ],
            [
                'category' => 'Marine and Motorbikes',
                'tier' => 'A',
                'age' => 'Used 6-9 Yrs',
                'rate' => '10.49',
            ],
            [
                'category' => 'Marine and Motorbikes',
                'tier' => 'A',
                'age' => 'Used 10+ Yrs',
                'rate' => '11.49',
            ],
            [
                'category' => 'Marine and Motorbikes',
                'tier' => 'B',
                'age' => 'New',
                'rate' => '9.74',
            ],
            [
                'category' => 'Marine and Motorbikes',
                'tier' => 'B',
                'age' => 'Used 0-5 Yrs',
                'rate' => '10.49',
            ],
            [
                'category' => 'Marine and Motorbikes',
                'tier' => 'B',
                'age' => 'Used 6-9 Yrs',
                'rate' => '11.99',
            ],
            [
                'category' => 'Marine and Motorbikes',
                'tier' => 'B',
                'age' => 'Used 10+ Yrs',
                'rate' => '12.99',
            ],
            [
                'category' => 'Marine and Motorbikes',
                'tier' => 'C',
                'age' => 'New',
                'rate' => '13.74',
            ],
            [
                'category' => 'Marine and Motorbikes',
                'tier' => 'C',
                'age' => 'Used 0-5 Yrs',
                'rate' => '15.44',
            ],
            [
                'category' => 'Marine and Motorbikes',
                'tier' => 'C',
                'age' => 'Used 6-9 Yrs',
                'rate' => '15.74',
            ],
            [
                'category' => 'Marine and Motorbikes',
                'tier' => 'C',
                'age' => 'Used 10+ Yrs',
                'rate' => '16.74',
            ],
            [
                'category' => 'Caravans',
                'tier' => 'A',
                'age' => 'New',
                'rate' => '8.39',
            ],
            [
                'category' => 'Caravans',
                'tier' => 'A',
                'age' => 'Used 0-5 Yrs',
                'rate' => '8.79',
            ],
            [
                'category' => 'Caravans',
                'tier' => 'A',
                'age' => 'Used 6-9 Yrs',
                'rate' => '10.24',
            ],
            [
                'category' => 'Caravans',
                'tier' => 'A',
                'age' => 'Used 10+ Yrs',
                'rate' => '11.24',
            ],
            [
                'category' => 'Caravans',
                'tier' => 'B',
                'age' => 'New',
                'rate' => '9.49',
            ],
            [
                'category' => 'Caravans',
                'tier' => 'B',
                'age' => 'Used 0-5 Yrs',
                'rate' => '10.24',
            ],
            [
                'category' => 'Caravans',
                'tier' => 'B',
                'age' => 'Used 6-9 Yrs',
                'rate' => '11.74',
            ],
            [
                'category' => 'Caravans',
                'tier' => 'B',
                'age' => 'Used 10+ Yrs',
                'rate' => '12.74',
            ],
            [
                'category' => 'Caravans',
                'tier' => 'C',
                'age' => 'New',
                'rate' => '13.49',
            ],
            [
                'category' => 'Caravans',
                'tier' => 'C',
                'age' => 'Used 0-5 Yrs',
                'rate' => '15.09',
            ],
            [
                'category' => 'Caravans',
                'tier' => 'C',
                'age' => 'Used 6-9 Yrs',
                'rate' => '15.49',
            ],
            [
                'category' => 'Caravans',
                'tier' => 'C',
                'age' => 'Used 10+ Yrs',
                'rate' => '16.49',
            ],
        ]);
    }
}
