<?php

namespace Database\Seeders\Quotes;

use App\Quotes\Institutions\WisrAuto\Enums\AgeRange;
use App\Quotes\Institutions\WisrAuto\Enums\CategoryType;
use App\Quotes\Institutions\WisrAuto\Enums\CreditScoreRange;
use App\Quotes\Models\Rates\WisrAutoBaseRate;
use Illuminate\Database\Seeder;

class WisrAutoRatesTableSeeder extends Seeder
{
    public function run()
    {
        WisrAutoBaseRate::query()->delete();
        WisrAutoBaseRate::insert([
            [
                'category' => CategoryType::HomeOwner,
                'credit_score' => CreditScoreRange::OverFourHundredFifty,
                'age' => AgeRange::ZeroToOneYears,
                'rate' => 8.54,
            ],
            [
                'category' => CategoryType::HomeOwner,
                'credit_score' => CreditScoreRange::OverFourHundredFifty,
                'age' => AgeRange::TwoToFourYears,
                'rate' => 9.04,
            ],
            [
                'category' => CategoryType::HomeOwner,
                'credit_score' => CreditScoreRange::OverFourHundredFifty,
                'age' => AgeRange::FiveToSevenYears,
                'rate' => 9.54,
            ],
            [
                'category' => CategoryType::HomeOwner,
                'credit_score' => CreditScoreRange::OverFourHundredFifty,
                'age' => AgeRange::EightToTwelveYears,
                'rate' => 10.29,
            ],
            [
                'category' => CategoryType::HomeOwner,
                'credit_score' => CreditScoreRange::ThreeHundredFiftyToFourHundredFortyNine,
                'age' => AgeRange::ZeroToOneYears,
                'rate' => 13.99,
            ],
            [
                'category' => CategoryType::HomeOwner,
                'credit_score' => CreditScoreRange::ThreeHundredFiftyToFourHundredFortyNine,
                'age' => AgeRange::TwoToFourYears,
                'rate' => 14.49,
            ],
            [
                'category' => CategoryType::HomeOwner,
                'credit_score' => CreditScoreRange::ThreeHundredFiftyToFourHundredFortyNine,
                'age' => AgeRange::FiveToSevenYears,
                'rate' => 14.99,
            ],
            [
                'category' => CategoryType::HomeOwner,
                'credit_score' => CreditScoreRange::ThreeHundredFiftyToFourHundredFortyNine,
                'age' => AgeRange::EightToTwelveYears,
                'rate' => 15.74,
            ],
            [
                'category' => CategoryType::Renters,
                'credit_score' => CreditScoreRange::OverSevenHundredThirty,
                'age' => AgeRange::ZeroToOneYears,
                'rate' => 9.29,
            ],
            [
                'category' => CategoryType::Renters,
                'credit_score' => CreditScoreRange::OverSevenHundredThirty,
                'age' => AgeRange::TwoToFourYears,
                'rate' => 9.79,
            ],
            [
                'category' => CategoryType::Renters,
                'credit_score' => CreditScoreRange::OverSevenHundredThirty,
                'age' => AgeRange::FiveToSevenYears,
                'rate' => 10.79,
            ],
            [
                'category' => CategoryType::Renters,
                'credit_score' => CreditScoreRange::OverSevenHundredThirty,
                'age' => AgeRange::EightToTwelveYears,
                'rate' => 11.79,
            ],
            [
                'category' => CategoryType::Renters,
                'credit_score' => CreditScoreRange::FiveHundredFourtyToSevenHundredTwentyNine,
                'age' => AgeRange::ZeroToOneYears,
                'rate' => 10.29,
            ],
            [
                'category' => CategoryType::Renters,
                'credit_score' => CreditScoreRange::FiveHundredFourtyToSevenHundredTwentyNine,
                'age' => AgeRange::TwoToFourYears,
                'rate' => 10.79,
            ],
            [
                'category' => CategoryType::Renters,
                'credit_score' => CreditScoreRange::FiveHundredFourtyToSevenHundredTwentyNine,
                'age' => AgeRange::FiveToSevenYears,
                'rate' => 11.79,
            ],
            [
                'category' => CategoryType::Renters,
                'credit_score' => CreditScoreRange::FiveHundredFourtyToSevenHundredTwentyNine,
                'age' => AgeRange::EightToTwelveYears,
                'rate' => 12.79,
            ],
            [
                'category' => CategoryType::Renters,
                'credit_score' => CreditScoreRange::FourHundredFiftyToFiveHundredThirtyNine,
                'age' => AgeRange::ZeroToOneYears,
                'rate' => 12.74,
            ],
            [
                'category' => CategoryType::Renters,
                'credit_score' => CreditScoreRange::FourHundredFiftyToFiveHundredThirtyNine,
                'age' => AgeRange::TwoToFourYears,
                'rate' => 13.24,
            ],
            [
                'category' => CategoryType::Renters,
                'credit_score' => CreditScoreRange::FourHundredFiftyToFiveHundredThirtyNine,
                'age' => AgeRange::FiveToSevenYears,
                'rate' => 14.24,
            ],
            [
                'category' => CategoryType::Renters,
                'credit_score' => CreditScoreRange::FourHundredFiftyToFiveHundredThirtyNine,
                'age' => AgeRange::EightToTwelveYears,
                'rate' => 15.24,
            ],
            [
                'category' => CategoryType::Renters,
                'credit_score' => CreditScoreRange::ThreeHundredFiftyToFourHundredFortyNine,
                'age' => AgeRange::ZeroToOneYears,
                'rate' => 18.49,
            ],
            [
                'category' => CategoryType::Renters,
                'credit_score' => CreditScoreRange::ThreeHundredFiftyToFourHundredFortyNine,
                'age' => AgeRange::TwoToFourYears,
                'rate' => 18.99,
            ],
            [
                'category' => CategoryType::Renters,
                'credit_score' => CreditScoreRange::ThreeHundredFiftyToFourHundredFortyNine,
                'age' => AgeRange::FiveToSevenYears,
                'rate' => 19.49,
            ],
            [
                'category' => CategoryType::Renters,
                'credit_score' => CreditScoreRange::ThreeHundredFiftyToFourHundredFortyNine,
                'age' => AgeRange::EightToTwelveYears,
                'rate' => 20.24,
            ],
            [
                'category' => CategoryType::BoarderLivingAtHome,
                'credit_score' => CreditScoreRange::OverSevenHundredThirty,
                'age' => AgeRange::ZeroToOneYears,
                'rate' => 9.99,
            ],
            [
                'category' => CategoryType::BoarderLivingAtHome,
                'credit_score' => CreditScoreRange::OverSevenHundredThirty,
                'age' => AgeRange::TwoToFourYears,
                'rate' => 10.49,
            ],
            [
                'category' => CategoryType::BoarderLivingAtHome,
                'credit_score' => CreditScoreRange::OverSevenHundredThirty,
                'age' => AgeRange::FiveToSevenYears,
                'rate' => 11.49,
            ],
            [
                'category' => CategoryType::BoarderLivingAtHome,
                'credit_score' => CreditScoreRange::OverSevenHundredThirty,
                'age' => AgeRange::EightToTwelveYears,
                'rate' => 12.49,
            ],
            [
                'category' => CategoryType::BoarderLivingAtHome,
                'credit_score' => CreditScoreRange::FiveHundredFourtyToSevenHundredTwentyNine,
                'age' => AgeRange::ZeroToOneYears,
                'rate' => 11.09,
            ],
            [
                'category' => CategoryType::BoarderLivingAtHome,
                'credit_score' => CreditScoreRange::FiveHundredFourtyToSevenHundredTwentyNine,
                'age' => AgeRange::TwoToFourYears,
                'rate' => 11.59,
            ],
            [
                'category' => CategoryType::BoarderLivingAtHome,
                'credit_score' => CreditScoreRange::FiveHundredFourtyToSevenHundredTwentyNine,
                'age' => AgeRange::FiveToSevenYears,
                'rate' => 12.59,
            ],
            [
                'category' => CategoryType::BoarderLivingAtHome,
                'credit_score' => CreditScoreRange::FiveHundredFourtyToSevenHundredTwentyNine,
                'age' => AgeRange::EightToTwelveYears,
                'rate' => 13.59,
            ],
            [
                'category' => CategoryType::BoarderLivingAtHome,
                'credit_score' => CreditScoreRange::FourHundredFiftyToFiveHundredThirtyNine,
                'age' => AgeRange::ZeroToOneYears,
                'rate' => 13.99,
            ],
            [
                'category' => CategoryType::BoarderLivingAtHome,
                'credit_score' => CreditScoreRange::FourHundredFiftyToFiveHundredThirtyNine,
                'age' => AgeRange::TwoToFourYears,
                'rate' => 14.49,
            ],
            [
                'category' => CategoryType::BoarderLivingAtHome,
                'credit_score' => CreditScoreRange::FourHundredFiftyToFiveHundredThirtyNine,
                'age' => AgeRange::FiveToSevenYears,
                'rate' => 15.49,
            ],
            [
                'category' => CategoryType::BoarderLivingAtHome,
                'credit_score' => CreditScoreRange::FourHundredFiftyToFiveHundredThirtyNine,
                'age' => AgeRange::EightToTwelveYears,
                'rate' => 16.49,
            ],
            [
                'category' => CategoryType::BoarderLivingAtHome,
                'credit_score' => CreditScoreRange::ThreeHundredFiftyToFourHundredFortyNine,
                'age' => AgeRange::ZeroToOneYears,
                'rate' => 21.49,
            ],
            [
                'category' => CategoryType::BoarderLivingAtHome,
                'credit_score' => CreditScoreRange::ThreeHundredFiftyToFourHundredFortyNine,
                'age' => AgeRange::TwoToFourYears,
                'rate' => 21.99,
            ],
            [
                'category' => CategoryType::BoarderLivingAtHome,
                'credit_score' => CreditScoreRange::ThreeHundredFiftyToFourHundredFortyNine,
                'age' => AgeRange::FiveToSevenYears,
                'rate' => 22.49,
            ],
            [
                'category' => CategoryType::BoarderLivingAtHome,
                'credit_score' => CreditScoreRange::ThreeHundredFiftyToFourHundredFortyNine,
                'age' => AgeRange::EightToTwelveYears,
                'rate' => 23.24,
            ],
        ]);
    }
}
