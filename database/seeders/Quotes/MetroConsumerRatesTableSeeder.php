<?php

namespace Database\Seeders\Quotes;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MetroConsumerRatesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('metro_consumer_base_rates')->truncate();
        DB::table('metro_consumer_base_rates')->insert([
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 1',
                'credit_score' => '750+',
                'age' => 'New',
                'rate' => 8.89,
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 1',
                'credit_score' => '750+',
                'age' => '0-2 years',
                'rate' => 9.29,
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 1',
                'credit_score' => '750+',
                'age' => '3-5 years',
                'rate' => 9.79,
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 1',
                'credit_score' => '750+',
                'age' => '6+',
                'rate' => 11.09,
            ],

            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 2',
                'credit_score' => '600-750',
                'age' => 'New',
                'rate' => 9.29,
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 2',
                'credit_score' => '600-750',
                'age' => '0-2 years',
                'rate' => 9.69,
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 2',
                'credit_score' => '600-750',
                'age' => '3-5 years',
                'rate' => 10.19,
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 2',
                'credit_score' => '600-750',
                'age' => '6+',
                'rate' => 11.49,
            ],

            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 3',
                'credit_score' => '500-600',
                'age' => 'New',
                'rate' => 10.69,
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 3',
                'credit_score' => '500-600',
                'age' => '0-2 years',
                'rate' => 11.19,
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 3',
                'credit_score' => '500-600',
                'age' => '3-5 years',
                'rate' => 11.79,
            ],
            [
                'category' => 'asset backed rates',
                'tier' => 'Tier 3',
                'credit_score' => '500-600',
                'age' => '6+',
                'rate' => 12.89,
            ],
        ]);
    }
}
