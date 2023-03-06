<?php

namespace Database\Seeders\Tests;

use App\Models\Central\Lender;
use Illuminate\Database\Seeder;

class BrokerBibleLowDocTestSeeder extends Seeder
{
    public function run()
    {
        /** @var \App\Models\Central\Lender $lender */
        $lender = Lender::factory()->prime()->active()->create([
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
                'applicant_type' => 'Consumer',
                'type' => 'age-of-vehicle',
                'label' => '20 Years',
                'summary' => '20 years is an old car',
            ],
            [
                'applicant_type' => 'Consumer',
                'loan_type' => 'Low Doc',
                'type' => 'abn-length',
                'label' => '2 Years',
                'summary' => 'Applicant must have held their ABN for at least 2 years to be eligble for Low Doc applications',
            ],
            [
                'applicant_type' => 'Consumer',
                'type' => 'asset-types',
                'label' => 'Cars',
                'summary' => null,
            ],
            [
                'applicant_type' => 'Consumer',
                'loan_type' => 'Low Doc',
                'type' => 'max-vehicle-age',
                'label' => '15 Years',
                'summary' => 'Vehicle must be under 15 years of age and the end of the loan term',
            ],
            [
                'applicant_type' => 'Consumer',
                'type' => 'payment-frequency',
                'label' => 'Monthly',
                'summary' => 'Or fortnightly, you choose',
            ],
            [
                'applicant_type' => 'Consumer',
                'loan_type' => 'Low Doc',
                'type' => 'defaults',
                'label' => 'No',
                'summary' => 'Applicant cannot have any defaults on file to be eligible for low doc loans',
            ],
        ]);
    }
}
