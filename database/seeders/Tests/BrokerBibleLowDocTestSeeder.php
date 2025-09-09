<?php

namespace Database\Seeders\Tests;

use App\Models\Knowledge\Lender;
use Illuminate\Database\Seeder;

class BrokerBibleLowDocTestSeeder extends Seeder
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
