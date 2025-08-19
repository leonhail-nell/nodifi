<?php

namespace Database\Seeders\Quotes;

use App\Enums\LoanTerm;
use App\Quotes\Institutions\BrandedCommercial\Enums\AllowableResidualYears;
use App\Quotes\Models\Rates\BrandedCommercialAllowableResidual;
use Illuminate\Database\Seeder;

class BrandedCommercialAllowableResidualsTableSeeder extends Seeder
{
    public function run()
    {
        BrandedCommercialAllowableResidual::query()->delete();
        BrandedCommercialAllowableResidual::insert([
            [
                'years' => AllowableResidualYears::UpToThreeYears,
                'term' => LoanTerm::TERM_36_MONTHS,
                'rate' => 50,
            ],
            [
                'years' => AllowableResidualYears::UpToThreeYears,
                'term' => LoanTerm::TERM_48_MONTHS,
                'rate' => 40,
            ],
            [
                'years' => AllowableResidualYears::UpToThreeYears,
                'term' => LoanTerm::TERM_60_MONTHS,
                'rate' => 30,
            ],
            [
                'years' => AllowableResidualYears::ThreeToFiveYears,
                'term' => LoanTerm::TERM_36_MONTHS,
                'rate' => 30,
            ],
            [
                'years' => AllowableResidualYears::ThreeToFiveYears,
                'term' => LoanTerm::TERM_48_MONTHS,
                'rate' => 25,
            ],
            [
                'years' => AllowableResidualYears::ThreeToFiveYears,
                'term' => LoanTerm::TERM_60_MONTHS,
                'rate' => 20,
            ],
        ]);
    }
}
