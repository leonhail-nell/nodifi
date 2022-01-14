<?php

/*
 *
 * BaseData (for use in TermSeeder)
 *
 * IMPORTANT!
 *
 * DO NOT change 'slug' or 'content' once records are seeded on production
 * - Changing 'slug' value WILL BREAK references in the seeding and in API client consumption).
 * - Changing 'content' value WILL BREAK the validity of existing 'commitments' records that reference the existing 'terms' records in the database
 *
 * The order of the array elements is inconsequential. So array elements (records) CAN be added in between existing array elements in this file, to keep the file organised.
 *
 *
 */

namespace Database\Seeds\Terms\Bits;

class TermsBaseData
{
    const TERMS = [


        /**
         *
         *  test
         *
         */


        [
            'slug' => 'test-1',
            'description' => 'Test term 1',
            'content' => 'test/test-1.jsonc',
        ],
        [
            'slug' => 'test-2',
            'description' => 'Test term 2',
            'content' => 'test/test-2.jsonc',
        ],
        [
            'slug' => 'test-3',
            'description' => 'Test term 3',
            'content' => 'test/test-3.jsonc',
        ],

        /**
         *
         *  plenti
         *
         */

        // plenti - individual

        [
            'slug' => 'plenti-privacy-individual-1',
            'description' => null,
            'content' => 'plenti/individual/plenti-privacy-individual-1.jsonc',
        ],
        [
            'slug' => 'plenti-credit-reporting-individual-1',
            'description' => null,
            'content' => 'plenti/individual/plenti-credit-reporting-individual-1.jsonc',
        ],
        [
            'slug' => 'plenti-credit-guide-individual-1',
            'description' => null,
            'content' => 'plenti/individual/plenti-credit-guide-individual-1.jsonc',
        ],
        [
            'slug' => 'plenti-balloon-individual-1',
            'description' => null,
            'content' => 'plenti/individual/plenti-balloon-individual-1.jsonc',
        ],

        /**
         *
         *  now
         *
         */


        // now - individual

        [
            'slug' => 'now-accuracy-individual-1',
            'description' => null,
            'content' => 'now/individual/now-accuracy-individual-1.jsonc',
        ],
        [
            'slug' => 'now-privacy-individual-1',
            'description' => null,
            'content' => 'now/individual/now-privacy-individual-1.jsonc',
        ],
        [
            'slug' => 'now-discretionary-expenses-individual-1',
            'description' => null,
            'content' => 'now/individual/now-discretionary-expenses-individual-1.jsonc',
        ],
        [
            'slug' => 'now-electronic-communication-individual-1',
            'description' => null,
            'content' => 'now/individual/now-electronic-communication-individual-1.jsonc',
        ],
        [
            'slug' => 'now-equifax-verification-exchange-individual-1',
            'description' => null,
            'content' => 'now/individual/now-equifax-verification-exchange-individual-1.jsonc',
        ],

        // now - joint

        [
            'slug' => 'now-accuracy-joint-1',
            'description' => null,
            'content' => 'now/joint/now-accuracy-joint-1.jsonc',
        ],
        [
            'slug' => 'now-privacy-joint-1',
            'description' => null,
            'content' => 'now/joint/now-privacy-joint-1.jsonc',
        ],
        [
            'slug' => 'now-discretionary-expenses-joint-1',
            'description' => null,
            'content' => 'now/joint/now-discretionary-expenses-joint-1.jsonc',
        ],
        [
            'slug' => 'now-electronic-communication-joint-1',
            'description' => null,
            'content' => 'now/joint/now-electronic-communication-joint-1.jsonc',
        ],
        [
            'slug' => 'now-equifax-verification-exchange-joint-1',
            'description' => null,
            'content' => 'now/joint/now-equifax-verification-exchange-joint-1.jsonc',
        ],
    ];

    public static function terms()
    {
        return self::TERMS;
    }
}
