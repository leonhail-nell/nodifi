<?php

/*
 *
 * BaseData (for use in LenderSeeder)
 *
 * IMPORTANT!
 *
 * slug
 * - DO NOT change 'slug' once records are seeded on production
 * - Changing 'slug' value WILL BREAK references in the seeding and in API client consumption).
 *
 * lender_slug
 * - The lender-quote-algorithm record will be related to the lender where lenders.slug == lender_slug
 *
 */

namespace Database\Seeds\Lenders\Bits;

class LenderQuoteAlgorithmBaseData
{
    const LENDER_SLUG = [
        [
            'slug' => 'nod-asset-angle',
            'lender_slug' => 'angle',
        ],
        [
            'slug' => 'nod-asset-anz-edge',
            'lender_slug' => 'anz',
        ],
        [
            'slug' => 'nod-asset-anz-other-wheels',
            'lender_slug' => 'anz',
        ],
        [
            'slug' => 'nod-asset-macquarie',
            'lender_slug' => 'macquarie',
        ],
        [
            'slug' => 'nod-asset-pepper',
            'lender_slug' => 'pepper',
        ],
        [
            'slug' => 'nod-asset-metro',
            'lender_slug' => 'metro',
        ],
        [
            'slug' => 'nod-asset-capital',
            'lender_slug' => 'capital',
        ],
        [
            'slug' => 'nod-asset-first-mac',
            'lender_slug' => 'first-mac',
        ],
        [
            'slug' => 'nod-asset-nab',
            'lender_slug' => 'nab',
        ],
        [
            'slug' => 'nod-asset-westpac',
            'lender_slug' => 'westpac',
        ],
        [
            'slug' => 'nod-asset-plenti',
            'lender_slug' => 'plenti',
        ],
        [
            'slug' => 'nod-asset-pepper-consumer',
            'lender_slug' => 'pepper',
        ],
        [
            'slug' => 'nod-asset-liberty',
            'lender_slug' => 'liberty',
        ],
        [
            'slug' => 'nod-asset-liberty-commercial',
            'lender_slug' => 'liberty',
        ],
        [
            'slug' => 'nod-asset-ammf',
            'lender_slug' => 'ammf',
        ],
        [
            'slug' => 'nod-asset-afs',
            'lender_slug' => 'afs',
        ],
        [
            'slug' => 'nod-asset-latitude',
            'lender_slug' => 'latitude',
        ],
        [
            'slug' => 'nod-asset-wisr-auto',
            'lender_slug' => 'wisr',
        ],
        [
            'slug' => 'nod-asset-resimac',
            'lender_slug' => 'resimac',
        ],
        [
            'slug' => 'nod-asset-morris',
            'lender_slug' => 'resimac',
        ],
        [
            'slug' => 'nod-personal-wisr',
            'lender_slug' => 'wisr',
        ],
        [
            'slug' => 'api-personal-society-one',
            'lender_slug' => 'society-one',
        ],
        [
            'slug' => 'api-personal-plenti',
            'lender_slug' => 'plenti',
        ],
        [
            'slug' => 'api-personal-now-finance',
            'lender_slug' => 'now-finance',
        ],
        [
            'slug' => 'nod-asset-grow',
            'lender_slug' => 'grow',
        ],
        [
            'slug' => 'nod-asset-flexi-commercial',
            'lender_slug' => 'flexi',
        ],
        [
            'slug' => 'nod-asset-selfco-leasing',
            'lender_slug' => 'selfco',
        ],
    ];

    public static function lenderSlugs()
    {
        return self::LENDER_SLUG;
    }
}
