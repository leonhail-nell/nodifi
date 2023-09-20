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
            'features' => [],
        ],
        [
            'name' => 'Angle',
            'slug' => Enums\LenderSlug::Angle->value,
            'logo' => 'lender-logo-angle',
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'ANZ',
            'slug' => Enums\LenderSlug::ANZ->value,
            'logo' => 'lender-logo-anz',
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Macquarie',
            'slug' => Enums\LenderSlug::Macquarie->value,
            'logo' => 'lender-logo-mcquarie',
            'features' => [
                Enums\LenderFeature::CommercialSecured,
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
        [
            'name' => 'Pepper',
            'slug' => Enums\LenderSlug::Pepper->value,
            'logo' => 'lender-logo-pepper',
            'features' => [
                Enums\LenderFeature::CommercialSecured,
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
        [
            'name' => 'Metro',
            'slug' => Enums\LenderSlug::Metro->value,
            'logo' => 'lender-logo-metro',
            'features' => [
                Enums\LenderFeature::CommercialSecured,
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
        [
            'name' => 'Capital',
            'slug' => Enums\LenderSlug::Capital->value,
            'logo' => 'lender-logo-capital',
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'First Mac',
            'slug' => Enums\LenderSlug::FirstMac->value,
            'logo' => 'lender-logo-firstmac',
            'features' => [
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
        [
            'name' => 'NAB',
            'slug' => Enums\LenderSlug::NAB->value,
            'logo' => 'lender-logo-nab',
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Westpac',
            'slug' => Enums\LenderSlug::Westpac->value,
            'logo' => 'lender-logo-westpac',
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Plenti',
            'slug' => Enums\LenderSlug::Plenti->value,
            'logo' => 'lender-logo-plenti',
            'features' => [
                Enums\LenderFeature::ConsumerSecured,
                Enums\LenderFeature::ConsumerUnsecured,
            ],
        ],
        [
            'name' => 'Liberty',
            'slug' => Enums\LenderSlug::Liberty->value,
            'logo' => 'lender-logo-liberty',
            'features' => [
                Enums\LenderFeature::CommercialSecured,
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
        [
            'name' => 'AMMF',
            'slug' => Enums\LenderSlug::AMMF->value,
            'logo' => 'lender-logo-ammf',
            'features' => [
                Enums\LenderFeature::CommercialSecured,
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
        [
            'name' => 'AFS',
            'slug' => Enums\LenderSlug::AFS->value,
            'logo' => 'lender-logo-afs',
            'features' => [],
        ],
        [
            'name' => 'Latitude',
            'slug' => Enums\LenderSlug::Latitude->value,
            'logo' => 'lender-logo-latitude',
            'features' => [
                Enums\LenderFeature::ConsumerUnsecured,
            ],
        ],
        [
            'name' => 'Wisr',
            'slug' => Enums\LenderSlug::Wisr->value,
            'logo' => 'lender-logo-wisr',
            'features' => [
                Enums\LenderFeature::ConsumerSecured,
                Enums\LenderFeature::ConsumerUnsecured,
            ],
        ],
        [
            'name' => 'Resimac',
            'slug' => Enums\LenderSlug::Resimac->value,
            'logo' => 'lender-logo-resimac',
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Morris',
            'slug' => Enums\LenderSlug::Morris->value,
            'logo' => 'lender-logo-morris',
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Society One',
            'slug' => Enums\LenderSlug::SocietyOne->value,
            'logo' => 'lender-logo-society',
            'features' => [
                Enums\LenderFeature::ConsumerUnsecured,
            ],
        ],
        [
            'name' => 'Now Finance',
            'slug' => Enums\LenderSlug::NowFinance->value,
            'logo' => 'lender-logo-nowfinance',
            'features' => [
                Enums\LenderFeature::ConsumerUnsecured,
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
        [
            'name' => 'Grow',
            'slug' => Enums\LenderSlug::Grow->value,
            'logo' => 'lender-logo-grow',
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Flexi Commercial',
            'slug' => Enums\LenderSlug::FlexiCommercial->value,
            'logo' => 'lender-logo-flexicomm',
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Selfco Leasing',
            'slug' => Enums\LenderSlug::SelfcoLeasing->value,
            'logo' => 'lender-logo-selfco',
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Finance One',
            'slug' => Enums\LenderSlug::FinanceOne->value,
            'logo' => 'lender-logo-financeone',
            'features' => [
                Enums\LenderFeature::ConsumerSecured,
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Money Place',
            'slug' => Enums\LenderSlug::MoneyPlace->value,
            'logo' => 'lender-logo-moneyplace',
            'features' => [
                Enums\LenderFeature::ConsumerUnsecured,
            ],
        ],
        [
            'name' => 'Money 3',
            'slug' => Enums\LenderSlug::Money3->value,
            'logo' => 'lender-logo-money',
            'features' => [
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
        [
            'name' => 'Alex Bank',
            'slug' => Enums\LenderSlug::AlexBank->value,
            'logo' => 'lender-logo-alexbank',
            'features' => [
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
    ];
}
