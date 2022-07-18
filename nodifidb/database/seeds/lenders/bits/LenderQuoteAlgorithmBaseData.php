<?php

/*
 *
 * BaseData (for use in LenderSeeder)
 *
 * IMPORTANT!
 *
 * DO NOT change 'slug' once records are seeded on production
 * - Changing 'slug' value WILL BREAK references in the seeding and in API client consumption).
 *
 *
 *
 */

namespace Database\Seeds\Lenders\Bits;

class LenderQuoteAlgorithmBaseData
{
    const LENDER_SLUG = [
        [
            'slug' => 'nod-asset-angle',
        ],
        [
            'slug' => 'nod-asset-anz-edge',
        ],
        [
            'slug' => 'nod-asset-anz-other-wheels',
        ],
        [
            'slug' => 'nod-asset-macquarie',
        ],
        [
            'slug' => 'nod-asset-pepper',
        ],
        [
            'slug' => 'nod-asset-metro',
        ],
        [
            'slug' => 'nod-asset-capital',
        ],
        [
            'slug' => 'nod-asset-first-mac',
        ],
        [
            'slug' => 'nod-asset-nab',
        ],
        [
            'slug' => 'nod-asset-westpac',
        ],
        [
            'slug' => 'nod-asset-plenti',
        ],
        [
            'slug' => 'nod-asset-pepper-consumer',
        ],
        [
            'slug' => 'nod-asset-liberty',
        ],
        [
            'slug' => 'nod-asset-liberty-commercial',
        ],
        [
            'slug' => 'nod-asset-ammf',
        ],
        [
            'slug' => 'nod-asset-afs',
        ],
        [
            'slug' => 'nod-asset-latitude',
        ],
        [
            'slug' => 'nod-asset-wisr-auto',
        ],
        [
            'slug' => 'nod-asset-resimac',
        ],
        [
            'slug' => 'nod-asset-morris',
        ],
        [
            'slug' => 'nod-personal-wisr',
        ],
        [
            'slug' => 'api-personal-society-one',
        ],
        [
            'slug' => 'api-personal-plenti',
        ],
        [
            'slug' => 'api-personal-now-finance',
        ],
        [
            'slug' => 'nod-asset-grow',
        ],
        [
            'slug' => 'nod-asset-flexi-commercial',
        ],
        [
            'slug' => 'nod-asset-selfco-leasing',
        ]
    ];

    public static function lenderSlugs()
    {
        return self::LENDER_SLUG;
    }
}
