<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WestpacResidualAmountTableSeeder extends Seeder
{
    public function run()
    {
        DB::connection('quotes')->table('westpac_residuals_amount')->truncate();
        DB::connection('quotes')->table('westpac_residuals_amount')->insert([
            [
                'category' => 'Motor Vehicles',
                'term' => '12',
                'amount' => '0',
            ],
            [
                'category' => 'Motor Vehicles',
                'term' => '24',
                'amount' => '0.60',
            ],
            [
                'category' => 'Motor Vehicles',
                'term' => '36',
                'amount' => '0.50',
            ],
            [
                'category' => 'Motor Vehicles',
                'term' => '48',
                'amount' => '0.40',
            ],
            [
                'category' => 'Motor Vehicles',
                'term' => '60',
                'amount' => '0.30',
            ],
            [
                'category' => 'Motor Vehicles',
                'term' => '>60',
                'amount' => '0',
            ],
            [
                'category' => 'Commercial',
                'term' => '12',
                'amount' => '0',
            ],
            [
                'category' => 'Commercial',
                'term' => '24',
                'amount' => '0.60',
            ],
            [
                'category' => 'Commercial',
                'term' => '36',
                'amount' => '0.50',
            ],
            [
                'category' => 'Commercial',
                'term' => '48',
                'amount' => '0.40',
            ],
            [
                'category' => 'Commercial',
                'term' => '60',
                'amount' => '0.30',
            ],
            [
                'category' => 'Commercial',
                'term' => '>60',
                'amount' => '0',
            ],
            [
                'category' => 'Trailers',
                'term' => '12',
                'amount' => '0',
            ],
            [
                'category' => 'Trailers',
                'term' => '24',
                'amount' => '0.65',
            ],
            [
                'category' => 'Trailers',
                'term' => '36',
                'amount' => '0.50',
            ],
            [
                'category' => 'Trailers',
                'term' => '48',
                'amount' => '0.45',
            ],
            [
                'category' => 'Trailers',
                'term' => '60',
                'amount' => '0.35',
            ],
            [
                'category' => 'Trailers',
                'term' => '>60',
                'amount' => '0',
            ],
            [
                'category' => 'Other',
                'term' => '12',
                'amount' => '0',
            ],
            [
                'category' => 'Other',
                'term' => '24',
                'amount' => '0.65',
            ],
            [
                'category' => 'Other',
                'term' => '36',
                'amount' => '0.50',
            ],
            [
                'category' => 'Other',
                'term' => '48',
                'amount' => '0.45',
            ],
            [
                'category' => 'Other',
                'term' => '60',
                'amount' => '0.35',
            ],
            [
                'category' => 'Other',
                'term' => '>60',
                'amount' => '0',
            ],
        ]);
    }
}
