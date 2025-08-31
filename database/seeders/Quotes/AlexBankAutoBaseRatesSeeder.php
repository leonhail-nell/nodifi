<?php

namespace Database\Seeders\Quotes;

use App\Quotes\Institutions\AlexBank\Enums\ComprehensiveCreditScoreRange;
use App\Quotes\Institutions\AlexBank\Enums\VehicleAgeTerms;
use App\Quotes\Models\Rates\AlexBankBaseRate;
use Illuminate\Database\Seeder;

class AlexBankAutoBaseRatesSeeder extends Seeder
{
    public function run()
    {
        AlexBankBaseRate::query()->delete();
        AlexBankBaseRate::insert([
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => ComprehensiveCreditScoreRange::OverNineHundredFiftyOne,
                'age' => VehicleAgeTerms::ZeroToFiveYears,
                'rate' => 6.99,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => ComprehensiveCreditScoreRange::NineHundredOneToNineHundredFifty,
                'age' => VehicleAgeTerms::ZeroToFiveYears,
                'rate' => 7.49,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => ComprehensiveCreditScoreRange::EightHundredFiftyOneToNineHundred,
                'age' => VehicleAgeTerms::ZeroToFiveYears,
                'rate' => 8.49,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => ComprehensiveCreditScoreRange::EightHundredOneToEightHundredFifty,
                'age' => VehicleAgeTerms::ZeroToFiveYears,
                'rate' => 9.24,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => ComprehensiveCreditScoreRange::SevenHundredFiftyOneToEightHundred,
                'age' => VehicleAgeTerms::ZeroToFiveYears,
                'rate' => 9.24,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => ComprehensiveCreditScoreRange::SevenHundredOneToSevenHundredFifty,
                'age' => VehicleAgeTerms::ZeroToFiveYears,
                'rate' => 9.99,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => ComprehensiveCreditScoreRange::SixHundredFiftyOneToSevenHundred,
                'age' => VehicleAgeTerms::ZeroToFiveYears,
                'rate' => 12.24,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => ComprehensiveCreditScoreRange::SixHundredOneToSixHundredFifty,
                'age' => VehicleAgeTerms::ZeroToFiveYears,
                'rate' => 14.24,
            ],

            [
                'category' => 'Secured',
                'comprehensive_credit_score' => ComprehensiveCreditScoreRange::OverNineHundredFiftyOne,
                'age' => VehicleAgeTerms::SixToSevenYears,
                'rate' => 9.99,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => ComprehensiveCreditScoreRange::NineHundredOneToNineHundredFifty,
                'age' => VehicleAgeTerms::SixToSevenYears,
                'rate' => 11.24,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => ComprehensiveCreditScoreRange::EightHundredFiftyOneToNineHundred,
                'age' => VehicleAgeTerms::SixToSevenYears,
                'rate' => 12.49,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => ComprehensiveCreditScoreRange::EightHundredOneToEightHundredFifty,
                'age' => VehicleAgeTerms::SixToSevenYears,
                'rate' => 13.24,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => ComprehensiveCreditScoreRange::SevenHundredFiftyOneToEightHundred,
                'age' => VehicleAgeTerms::SixToSevenYears,
                'rate' => 13.99,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => ComprehensiveCreditScoreRange::SevenHundredOneToSevenHundredFifty,
                'age' => VehicleAgeTerms::SixToSevenYears,
                'rate' => 15.49,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => ComprehensiveCreditScoreRange::SixHundredFiftyOneToSevenHundred,
                'age' => VehicleAgeTerms::SixToSevenYears,
                'rate' => 16.74,
            ],
            [
                'category' => 'Secured',
                'comprehensive_credit_score' => ComprehensiveCreditScoreRange::SixHundredOneToSixHundredFifty,
                'age' => VehicleAgeTerms::SixToSevenYears,
                'rate' => 17.99,
            ],
        ]);
    }
}
