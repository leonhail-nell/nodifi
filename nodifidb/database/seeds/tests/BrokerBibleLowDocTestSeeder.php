<?php

use App\Models\Central\Lender;
use Illuminate\Database\Seeder;

class BrokerBibleLowDocTestSeeder extends Seeder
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
                'loan_type' => 'Low Doc',
                'type' => 'abn-length',
                'label' => '2 Years',
                'summary' => 'Applicant must have held their ABN for at least 2 years to be eligble for Low Doc applications',
            ],
            [
                'type' => 'asset-types',
                'label' => 'Cars',
                'summary' => null,
            ],
            [
                'loan_type' => 'Low Doc',
                'type' => 'max-vehicle-age',
                'label' => '15 Years',
                'summary' => 'Vehicle must be under 15 years of age and the end of the loan term',
            ],
            [
                'type' => 'payment-frequency',
                'label' => 'Monthly',
                'summary' => 'Or fortnightly, you choose',
            ],
            [
                'loan_type' => 'Low Doc',
                'type' => 'defaults',
                'label' => 'No',
                'summary' => 'Applicant cannot have any defaults on file to be eligible for low doc loans',
            ],
        ]);
    }
}
