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

namespace Database\Seeders\Lenders;

class LenderQuoteAlgorithmBaseData
{
    public const DATA = [
        [
            'slug' => 'nod-asset-angle',
            'lender_slug' => 'angle',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-anz-edge',
            'lender_slug' => 'anz',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-anz-other-wheels',
            'lender_slug' => 'anz',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-macquarie',
            'lender_slug' => 'macquarie',
            'lender_submission_connector_type_id' => 13,
        ],
        [
            'slug' => 'nod-asset-pepper',
            'lender_slug' => 'pepper',
            'lender_submission_connector_type_id' => 5,
        ],
        [
            'slug' => 'nod-asset-metro',
            'lender_slug' => 'metro',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-capital',
            'lender_slug' => 'capital',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-first-mac',
            'lender_slug' => 'first-mac',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-nab',
            'lender_slug' => 'nab',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-westpac',
            'lender_slug' => 'westpac',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-plenti',
            'lender_slug' => 'plenti',
            'lender_submission_connector_type_id' => 2,
        ],
        [
            'slug' => 'nod-asset-pepper-consumer',
            'lender_slug' => 'pepper',
            'lender_submission_connector_type_id' => 5,
        ],
        [
            'slug' => 'nod-asset-liberty',
            'lender_slug' => 'liberty',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-liberty-commercial',
            'lender_slug' => 'liberty',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-ammf',
            'lender_slug' => 'ammf',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-afs',
            'lender_slug' => 'afs',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-latitude',
            'lender_slug' => 'latitude',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-wisr-auto',
            'lender_slug' => 'wisr',
            'lender_submission_connector_type_id' => 7,
        ],
        [
            'slug' => 'nod-asset-resimac',
            'lender_slug' => 'resimac',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-morris',
            'lender_slug' => 'morris',
            'lender_submission_connector_type_id' => 6,
        ],
        [
            'slug' => 'nod-personal-wisr',
            'lender_slug' => 'wisr',
            'lender_submission_connector_type_id' => 7,
        ],
        [
            'slug' => 'api-personal-society-one',
            'lender_slug' => 'society-one',
            'lender_submission_connector_type_id' => 4,
        ],
        [
            'slug' => 'api-personal-plenti',
            'lender_slug' => 'plenti',
            'lender_submission_connector_type_id' => 3,
        ],
        [
            'slug' => 'api-personal-now-finance',
            'lender_slug' => 'now-finance',
            'lender_submission_connector_type_id' => 1,
        ],
        [
            'slug' => 'nod-asset-now-finance',
            'lender_slug' => 'now-finance',
            'lender_submission_connector_type_id' => 1,
        ],
        [
            'slug' => 'nod-asset-dynamoney',
            'lender_slug' => 'dynamoney',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-flexi-commercial',
            'lender_slug' => 'flexi',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-selfco-leasing',
            'lender_slug' => 'selfco',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-finance-one-commercial',
            'lender_slug' => 'finance-one',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-plenti-auto-mortgage',
            'lender_slug' => 'plenti',
            'lender_submission_connector_type_id' => 2,
        ],
        [
            'slug' => 'api-money-place',
            'lender_slug' => 'money-place',
            'lender_submission_connector_type_id' => 12,
        ],
        [
            'slug' => 'api-secured-money-3',
            'lender_slug' => 'money-3',
            'lender_submission_connector_type_id' => 10,
        ],
        [
            'slug' => 'api-finance-one',
            'lender_slug' => 'finance-one',
            'lender_submission_connector_type_id' => 11,
        ],
        [
            'slug' => 'nod-asset-alex-bank',
            'lender_slug' => 'alex-bank',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'api-westpac',
            'lender_slug' => 'westpac',
            'lender_submission_connector_type_id' => 14,
        ],
        [
            'slug' => 'api-capital',
            'lender_slug' => 'capital',
            'lender_submission_connector_type_id' => 15,
        ],
        [
            'slug' => 'nod-asset-autopay-commercial',
            'lender_slug' => 'moneyme-autopay',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-autopay-consumer',
            'lender_slug' => 'moneyme-autopay',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-metro-consumer',
            'lender_slug' => 'metro',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-azora-commercial',
            'lender_slug' => 'azora',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-branded-commercial',
            'lender_slug' => 'branded-financial-services',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-branded-consumer',
            'lender_slug' => 'branded-financial-services',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-azora-consumer',
            'lender_slug' => 'azora',
            'lender_submission_connector_type_id' => null,
        ],
        [
            'slug' => 'nod-asset-money-tech-commercial',
            'lender_slug' => 'money-tech',
            'lender_submission_connector_type_id' => null,
        ],
    ];
}
