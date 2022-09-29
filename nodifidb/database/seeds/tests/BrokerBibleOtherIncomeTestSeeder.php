<?php

use App\Models\Central\Lender;
use Illuminate\Database\Seeder;

class BrokerBibleOtherIncomeTestSeeder extends Seeder
{
    public function run()
    {
        /** @var \App\Models\Central\Lender $lender */
        $lender = factory(Lender::class)->states(['prime', 'active'])->create([
            'name' => 'The Prime Lender',
            'logo' => 'lender-logo-theprimelender',
            'categories' => [
                'prime' => true,
                'midprime' => false,
                'subprime' => false,
            ],
            'applicant_types' => ['Consumer'],
            'loan_types' => ['Secured'],
        ]);

        $lender->facets()->createMany([
            [
                'type' => 'age-of-vehicle',
                'label' => '20 Years',
                'summary' => '20 years is an old car',
            ],
            [
                'loan_type' => 'Other Income',
                'type' => 'general-lender-income-notes',
                'label' => '',
                'summary' => 'There is something to be said about this',
            ],
            [
                'type' => 'asset-types',
                'label' => 'Cars',
                'summary' => null,
            ],
            [
                'loan_type' => 'Other Income',
                'type' => 'age-pension',
                'label' => 'Yes',
                'summary' => '80% of income received will be used',
            ],
            [
                'type' => 'payment-frequency',
                'label' => 'Monthly',
                'summary' => 'Or fortnightly, you choose',
            ],
            [
                'loan_type' => 'Other Income',
                'type' => 'family-tax-a',
                'label' => 'Yes',
                'summary' => 'Up to a total 80% of Family Tax Benefit Part A may be considered',
            ],
        ]);
    }
}
