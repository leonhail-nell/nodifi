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

namespace Database\Seeds\Terms\Bits;

class TermGroupsBaseData
{
    const TERM_GROUPS = [
        [
            'slug' => 'term-group-test-1',
            'description' => 'Term group test 1',
            'terms' => [
                "test-1",
                "test-2",
            ],
        ],
        [
            'slug' => 'term-group-test-2',
            'description' => 'Term group test 2',
            'terms' => [
                "test-2",
                "test-3",
            ],
        ],
        [
            'slug' => 'plenti-asset-submission',
            'description' => 'Used for all Plenti Asset submissions',
            'terms' => [
                "plenti-privacy-individual-1",
                "plenti-credit-reporting-individual-1",
                "plenti-credit-guide-individual-1",
                "plenti-balloon-individual-1",
            ],
        ],
        [
            'slug' => 'now-pl-submission-individual',
            'description' => 'Used for Now Finance Personal Loan submissions for INDIVIDUAL applicants',
            'terms' => [
                "now-accuracy-individual-1",
                "now-privacy-individual-1",
                "now-discretionary-expenses-individual-1",
                "now-electronic-communication-individual-1",
                "now-equifax-verification-exchange-individual-1",
            ],
        ],
        [
            'slug' => 'now-pl-submission-joint',
            'description' => 'Used for Now Finance Personal Loan submissions for JOINT applicants',
            'terms' => [
                "now-accuracy-joint-1",
                "now-privacy-joint-1",
                "now-discretionary-expenses-joint-1",
                "now-electronic-communication-joint-1",
                "now-equifax-verification-exchange-joint-1",
            ],
        ],
    ];

    public static function termGroups()
    {
        return self::TERM_GROUPS;
    }
}
