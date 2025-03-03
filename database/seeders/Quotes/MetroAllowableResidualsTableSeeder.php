<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;

class MetroAllowableResidualsTableSeeder extends Seeder
{
    public function run()
    {
        $now = Date::now();

        DB::connection('quotes')->table('metro_allowable_residuals')->truncate();
        DB::connection('quotes')->table('metro_allowable_residuals')->insert([
            [
                'id' => '1',
                'type' => 'Motor Vehicles',
                'term' => '12',
                'residual' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '2',
                'type' => 'Motor Vehicles',
                'term' => '24',
                'residual' => '0.6',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '3',
                'type' => 'Motor Vehicles',
                'term' => '36',
                'residual' => '0.5',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '4',
                'type' => 'Motor Vehicles',
                'term' => '48',
                'residual' => '0.4',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '5',
                'type' => 'Motor Vehicles',
                'term' => '60',
                'residual' => '0.3',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '6',
                'type' => 'Motor Vehicles',
                'term' => '>60',
                'residual' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '7',
                'type' => 'Trucks and Trailers',
                'term' => '12',
                'residual' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '8',
                'type' => 'Trucks and Trailers',
                'term' => '24',
                'residual' => '0.6',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '9',
                'type' => 'Trucks and Trailers',
                'term' => '36',
                'residual' => '0.5',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '10',
                'type' => 'Trucks and Trailers',
                'term' => '48',
                'residual' => '0.4',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '11',
                'type' => 'Trucks and Trailers',
                'term' => '60',
                'residual' => '0.3',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '12',
                'type' => 'Trucks and Trailers',
                'term' => '>60',
                'residual' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '13',
                'type' => 'Yellow Goods and Agricultural',
                'term' => '12',
                'residual' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '14',
                'type' => 'Yellow Goods and Agricultural',
                'term' => '24',
                'residual' => '0.6',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '15',
                'type' => 'Yellow Goods and Agricultural',
                'term' => '36',
                'residual' => '0.5',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '16',
                'type' => 'Yellow Goods and Agricultural',
                'term' => '48',
                'residual' => '0.4',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '17',
                'type' => 'Yellow Goods and Agricultural',
                'term' => '60',
                'residual' => '0.3',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '18',
                'type' => 'Yellow Goods and Agricultural',
                'term' => '>60',
                'residual' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '19',
                'type' => 'Leisure Goods and Other Equipment',
                'term' => '12',
                'residual' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '20',
                'type' => 'Leisure Goods and Other Equipment',
                'term' => '24',
                'residual' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '21',
                'type' => 'Leisure Goods and Other Equipment',
                'term' => '36',
                'residual' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '22',
                'type' => 'Leisure Goods and Other Equipment',
                'term' => '48',
                'residual' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '23',
                'type' => 'Leisure Goods and Other Equipment',
                'term' => '60',
                'residual' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => '24',
                'type' => 'Leisure Goods and Other Equipment',
                'term' => '>60',
                'residual' => '0',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
