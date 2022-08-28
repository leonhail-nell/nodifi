<?php

use App\Models\Central\Lender;
use Illuminate\Database\Seeder;

class PrimeLenderTestSeeder extends Seeder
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
                'type' => 'asset-types',
                'label' => 'Cars',
                'summary' => null,
            ],
            [
                'type' => 'payment-frequency',
                'label' => 'Monthly',
                'summary' => 'Or fortnightly, you choose',
            ],
        ]);
    }
}
