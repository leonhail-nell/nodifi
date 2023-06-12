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

use App\Enums;

class LendersBaseData
{
    public const DATA = [
        [
            'name' => 'Other',
            'slug' => Enums\LenderSlug::Other->value,
            'logo' => 'lender-logo-other',
        ],
        [
            'name' => 'Angle',
            'slug' => Enums\LenderSlug::Angle->value,
            'logo' => 'lender-logo-angle',
        ],
        [
            'name' => 'ANZ',
            'slug' => Enums\LenderSlug::ANZ->value,
            'logo' => 'lender-logo-anz',
        ],
        [
            'name' => 'Macquarie',
            'slug' => Enums\LenderSlug::Macquarie->value,
            'logo' => 'lender-logo-mcquarie',
        ],
        [
            'name' => 'Pepper',
            'slug' => Enums\LenderSlug::Pepper->value,
            'logo' => 'lender-logo-pepper',
        ],
        [
            'name' => 'Metro',
            'slug' => Enums\LenderSlug::Metro->value,
            'logo' => 'lender-logo-metro',
        ],
        [
            'name' => 'Capital',
            'slug' => Enums\LenderSlug::Capital->value,
            'logo' => 'lender-logo-capital',
        ],
        [
            'name' => 'First Mac',
            'slug' => Enums\LenderSlug::FirstMac->value,
            'logo' => 'lender-logo-firstmac',
        ],
        [
            'name' => 'NAB',
            'slug' => Enums\LenderSlug::NAB->value,
            'logo' => 'lender-logo-nab',
        ],
        [
            'name' => 'Westpac',
            'slug' => Enums\LenderSlug::Westpac->value,
            'logo' => 'lender-logo-westpac',
        ],
        [
            'name' => 'Plenti',
            'slug' => Enums\LenderSlug::Plenti->value,
            'logo' => 'lender-logo-plenti',
        ],
        [
            'name' => 'Liberty',
            'slug' => Enums\LenderSlug::Liberty->value,
            'logo' => 'lender-logo-liberty',
        ],
        [
            'name' => 'AMMF',
            'slug' => Enums\LenderSlug::AMMF->value,
            'logo' => 'lender-logo-ammf',
        ],
        [
            'name' => 'AFS',
            'slug' => Enums\LenderSlug::AFS->value,
            'logo' => 'lender-logo-afs',
        ],
        [
            'name' => 'Latitude',
            'slug' => Enums\LenderSlug::Latitude->value,
            'logo' => 'lender-logo-latitude',
        ],
        [
            'name' => 'Wisr',
            'slug' => Enums\LenderSlug::Wisr->value,
            'logo' => 'lender-logo-wisr',
        ],
        [
            'name' => 'Resimac',
            'slug' => Enums\LenderSlug::Resimac->value,
            'logo' => 'lender-logo-resimac',
        ],
        [
            'name' => 'Morris',
            'slug' => Enums\LenderSlug::Morris->value,
            'logo' => 'lender-logo-morris',
        ],
        [
            'name' => 'Society One',
            'slug' => Enums\LenderSlug::SocietyOne->value,
            'logo' => 'lender-logo-society',
        ],
        [
            'name' => 'Now Finance',
            'slug' => Enums\LenderSlug::NowFinance->value,
            'logo' => 'lender-logo-nowfinance',
        ],
        [
            'name' => 'Grow',
            'slug' => Enums\LenderSlug::Grow->value,
            'logo' => 'lender-logo-grow',
        ],
        [
            'name' => 'Flexi Commercial',
            'slug' => Enums\LenderSlug::FlexiCommercial->value,
            'logo' => 'lender-logo-flexicomm',
        ],
        [
            'name' => 'Selfco Leasing',
            'slug' => Enums\LenderSlug::SelfcoLeasing->value,
            'logo' => 'lender-logo-selfco',
        ],
        [
            'name' => 'Finance One Commercial',
            'slug' => Enums\LenderSlug::FinanceOneCommercial->value,
            'logo' => 'lender-logo-financeone',
        ],
        [
            'name' => 'Money Place',
            'slug' => Enums\LenderSlug::MoneyPlace->value,
            'logo' => 'lender-logo-moneyplace',
        ],
    ];
}
