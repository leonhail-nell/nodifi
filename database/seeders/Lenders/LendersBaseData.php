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
 */

namespace Database\Seeders\Lenders;

class LendersBaseData
{
    public const DATA = [
        [
            'name' => 'Other',
            'slug' => 'other',
            'logo' => 'lender-logo-other',
        ],
        [
            'name' => 'Angle',
            'slug' => 'angle',
            'logo' => 'lender-logo-angle',
        ],
        [
            'name' => 'ANZ',
            'slug' => 'anz',
            'logo' => 'lender-logo-anz',
        ],
        [
            'name' => 'Macquarie',
            'slug' => 'macquarie',
            'logo' => 'lender-logo-mcquarie',
        ],
        [
            'name' => 'Pepper',
            'slug' => 'pepper',
            'logo' => 'lender-logo-pepper',
        ],
        [
            'name' => 'Metro',
            'slug' => 'metro',
            'logo' => 'lender-logo-metro',
        ],
        [
            'name' => 'Capital',
            'slug' => 'capital',
            'logo' => 'lender-logo-capital',
        ],
        [
            'name' => 'First Mac',
            'slug' => 'first-mac',
            'logo' => 'lender-logo-firstmac',
        ],
        [
            'name' => 'NAB',
            'slug' => 'nab',
            'logo' => 'lender-logo-nab',
        ],
        [
            'name' => 'Westpac',
            'slug' => 'westpac',
            'logo' => 'lender-logo-westpac',
        ],
        [
            'name' => 'Plenti',
            'slug' => 'plenti',
            'logo' => 'lender-logo-plenti',
        ],
        [
            'name' => 'Liberty',
            'slug' => 'liberty',
            'logo' => 'lender-logo-liberty',
        ],
        [
            'name' => 'AMMF',
            'slug' => 'ammf',
            'logo' => 'lender-logo-ammf',
        ],
        [
            'name' => 'AFS',
            'slug' => 'afs',
            'logo' => 'lender-logo-afs',
        ],
        [
            'name' => 'Latitude',
            'slug' => 'latitude',
            'logo' => 'lender-logo-latitude',
        ],
        [
            'name' => 'Wisr',
            'slug' => 'wisr',
            'logo' => 'lender-logo-wisr',
        ],
        [
            'name' => 'Resimac',
            'slug' => 'resimac',
            'logo' => 'lender-logo-resimac',
        ],
        [
            'name' => 'Morris',
            'slug' => 'morris',
            'logo' => 'lender-logo-morris',
        ],
        [
            'name' => 'Society One',
            'slug' => 'society-one',
            'logo' => 'lender-logo-society',
        ],
        [
            'name' => 'Now Finance',
            'slug' => 'now-finance',
            'logo' => 'lender-logo-nowfinance',
        ],
        [
            'name' => 'Grow',
            'slug' => 'grow',
            'logo' => 'lender-logo-grow',
        ],
        [
            'name' => 'Flexi Commercial',
            'slug' => 'flexi',
            'logo' => 'lender-logo-flexicomm',
        ],
        [
            'name' => 'Selfco Leasing',
            'slug' => 'selfco',
            'logo' => 'lender-logo-selfco',
        ],
        [
            'name' => 'Finance One Commercial',
            'slug' => 'finance-one',
            'logo' => 'lender-logo-financeone',
        ],
        [
            'name' => 'Money Place',
            'slug' => 'money-place',
            'logo' => 'lender-logo-moneyplace',
        ],
    ];
}
