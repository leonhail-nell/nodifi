<?php

namespace Database\Seeders\Tests;

use App\Models\Central\Lender;
use Illuminate\Database\Seeder;

class PrimeLenderTestSeeder extends Seeder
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
                'name' => 'Age of vehicle',
                'type' => 'age-of-vehicle',
                'label' => '20 Years',
                'summary' => '20 years is an old car',
            ],
            [
                'applicant_type' => 'Consumer',
                'name' => 'Asset types',
                'type' => 'asset-types',
                'label' => 'Cars',
                'summary' => null,
            ],
            [
                'applicant_type' => 'Consumer',
                'name' => 'Payment frequency',
                'type' => 'payment-frequency',
                'label' => 'Monthly',
                'summary' => 'Or fortnightly, you choose',
            ],
        ]);
    }
}
