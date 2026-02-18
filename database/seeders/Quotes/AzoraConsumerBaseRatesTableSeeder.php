<?php

namespace Database\Seeders\Quotes;

use App\Quotes\Institutions\AzoraConsumer\Enums\CreditScore;
use App\Quotes\Models\Rates\AzoraConsumerBaseRate;
use Illuminate\Database\Seeder;

class AzoraConsumerBaseRatesTableSeeder extends Seeder
{
    public function run()
    {
        AzoraConsumerBaseRate::query()->delete();
        AzoraConsumerBaseRate::insert([
            [
                'credit_score' => CreditScore::Excellent,
                'rate' => 9.49,
            ],
            [
                'credit_score' => CreditScore::VeryGood,
                'rate' => 9.99,
            ],
            [
                'credit_score' => CreditScore::Good,
                'rate' => 10.49,
            ],
            [
                'credit_score' => CreditScore::Fair,
                'rate' => 13.99,
            ],
            [
                'credit_score' => CreditScore::Poor,
                'rate' => 21.99,
            ],
            [
                'credit_score' => CreditScore::VeryPoor,
                'rate' => 24.99,
            ],
            [
                'credit_score' => CreditScore::Bankrupt,
                'rate' => 18.99,
            ],
        ]);
    }
}
