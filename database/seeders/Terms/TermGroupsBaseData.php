<?php

/*
 *
 * BaseData (for use in TermSeeder)
 *
 * IMPORTANT!
 *
 * DO NOT change 'slug' once records are seeded on production (this may break API client consumption)
 * DO change the 'terms' that belong to each term group (if required). The seeder is designed to accomodate this.
 *
 */

namespace Database\Seeders\Terms;

class TermGroupsBaseData
{
    const TERM_GROUPS = [
        [
            'slug' => 'term-group-test-1',
            'description' => 'Term group test 1',
            'terms' => [
                'test-1',
                'test-2',
            ],
        ],
        [
            'slug' => 'term-group-test-2',
            'description' => 'Term group test 2',
            'terms' => [
                'test-2',
                'test-3',
            ],
        ],
        [
            'slug' => 'plenti-asset-submission',
            'description' => 'Used for all Plenti Asset submissions',
            'terms' => [
                'plenti-privacy-001',
                'plenti-credit-reporting-001',
                'plenti-credit-guide-001',
                'plenti-balloon-001',
            ],
        ],
        [
            'slug' => 'now-pl-submission-individual',
            'description' => 'Used for Now Finance Personal Loan submissions for INDIVIDUAL applicants',
            'terms' => [
                'now-accuracy-001',
                'now-access-001',
                'now-privacy-001',
                'now-discretionary-expenses-001',
                'now-electronic-communication-001',
                'now-equifax-verification-exchange-001',
            ],
        ],
        [
            'slug' => 'now-pl-submission-joint',
            'description' => 'Used for Now Finance Personal Loan submissions for JOINT applicants',
            'terms' => [
                'now-accuracy-002',
                'now-access-002',
                'now-privacy-002',
                'now-discretionary-expenses-002',
                'now-electronic-communication-002',
                'now-equifax-verification-exchange-002',
            ],
        ],
        [
            'slug' => 'society-pl-submission',
            'description' => 'Used for Society One Personal Loan submission',
            'terms' => [
                'society-credit-check-001',
                'society-privacy-disclosure-001',
            ],
        ],
        [
            'slug' => 'b2c-summary-individual',
            'description' => 'Used on b2c applications on the summary page',
            'terms' => [
                'b2c-summary-accuracy-001',
                'b2c-summary-equifax-001',
            ],
        ],
        [
            'slug' => 'b2c-summary-joint',
            'description' => 'Used on b2c applications on the summary page',
            'terms' => [
                'b2c-summary-accuracy-002',
                'b2c-summary-equifax-002',
            ],
        ],
        [
            'slug' => 'plenti-personal-submission',
            'description' => 'Used for all Plenti Personal submissions',
            'terms' => [
                'plenti-privacy-001',
                'plenti-credit-reporting-001',
                'plenti-credit-guide-001',
            ],
        ],
        [
            'slug' => 'pepper-asset-submission',
            'description' => 'Used for all Pepper Asset submissions',
            'terms' => [
                'pepper-privacy-001',
                'pepper-broker-declaration-001',
            ],
        ],
        [
            'slug' => 'wisr-personal-submission',
            'description' => 'Used for all Wisr Personal Submissions',
            'terms' => [
                'wisr-meets-eligibility-001',
                'wisr-privacy-consent-001',
                'wisr-access-seeker-001',
                'wisr-legal-authority-001',
                'wisr-identity-check-001',
                'wisr-electronic-communication-001',
                'wisr-acknowledge-wisr-criteria-001',
                'wisr-hard-credit-enquiry-001',
            ],
        ],
        [
            'slug' => 'wisr-asset-submission',
            'description' => 'Used for all Wisr Asset Submissions',
            'terms' => [
                'wisr-meets-eligibility-001',
                'wisr-privacy-consent-001',
                'wisr-access-seeker-001',
                'wisr-legal-authority-001',
                'wisr-identity-check-001',
                'wisr-electronic-communication-001',
                'wisr-acknowledge-wisr-criteria-001',
                'wisr-hard-credit-enquiry-001',
            ],
        ],
        [
            'slug' => 'submission-acknowledgements',
            'description' => 'Used for Submit to Lender via API',
            'terms' => [
                'privacy-disclosure-statements',
                'privacy-disclosure-and-credit-guide-and-quote',
                'cpd',
                'bid',
            ],
        ],
    ];
}
