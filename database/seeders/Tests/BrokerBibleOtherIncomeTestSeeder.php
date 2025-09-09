<?php

namespace Database\Seeders\Tests;

use App\Models\Knowledge\Lender;
use Illuminate\Database\Seeder;

class BrokerBibleOtherIncomeTestSeeder extends Seeder
{
    public function run(): void
    {
        /** @var \App\Models\Knowledge\Lender $lender */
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
                'loan_type' => 'Other Income',
                'type' => 'general-lender-income-notes',
                'label' => '',
                'summary' => 'There is something to be said about this',
            ],
            [
                'applicant_type' => 'Consumer',
                'type' => 'asset-types',
                'label' => 'Cars',
                'summary' => null,
            ],
            [
                'applicant_type' => 'Consumer',
                'loan_type' => 'Other Income',
                'type' => 'age-pension',
                'label' => 'Yes',
                'summary' => '80% of income received will be used',
            ],
            [
                'applicant_type' => 'Consumer',
                'type' => 'payment-frequency',
                'label' => 'Monthly',
                'summary' => 'Or fortnightly, you choose',
            ],
            [
                'applicant_type' => 'Consumer',
                'loan_type' => 'Other Income',
                'type' => 'family-tax-a',
                'label' => 'Yes',
                'summary' => 'Up to a total 80% of Family Tax Benefit Part A may be considered',
            ],
        ]);

        $lender->contacts()->createMany([
            [
                'type' => 'Broker Support',
                'name' => 'Myrna Reichel',
                'phone' => '(03) 9753 7392',
                'email' => 'jenkins.weston@example.com',
                'position' => 'Manager',
                'state' => ['nsw', 'vic', 'tas'],
            ],
            [
                'type' => 'Customer Support',
                'name' => 'Angeline Towne',
                'phone' => '07-7555-2229',
                'email' => 'prohaska.geovanni@example.org',
                'position' => 'Manager',
                'state' => ['nsw', 'qld'],
            ],
            [
                'type' => 'Individual',
                'name' => 'Raymond Vandervort I',
                'phone' => '0647-8117',
                'email' => 'mtorp@example.com',
                'position' => 'Janitor',
                'state' => ['nsw', 'sa'],
            ],
            [
                'type' => 'Individual',
                'name' => 'Dr. Nicklaus Abbott III',
                'phone' => '(08) 8994 3849',
                'email' => 'evie.goyette@example.com',
                'position' => 'Doctor',
                'state' => ['tas', 'vic', 'qld'],
            ],
            [
                'type' => 'Individual',
                'name' => 'Denice Sy',
                'phone' => '02-7935-2329',
                'email' => 'denice.sy@example.com',
                'position' => 'Staff',
                'state' => ['nsw', 'vic', 'qld'],
            ],
        ]);
    }
}
