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
            'business_name' => 'ACN 603 303 126 Pty Ltd',
            'address' => [
                'street_number' => 'Level 9, 360',
                'street_name' => 'Collins',
                'street_type' => 'Street',
                'suburb' => 'Melbourne',
                'state' => 'Victoria',
                'postcode' => '3000',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'ANZ',
            'slug' => Enums\LenderSlug::ANZ->value,
            'logo' => 'lender-logo-anz',
            'business_name' => 'ANZ Bank Limited',
            'address' => [
                'street_number' => '833',
                'street_name' => 'Collins',
                'street_type' => 'Street',
                'suburb' => 'Docklands',
                'state' => 'Victoria',
                'postcode' => '3008',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Macquarie',
            'slug' => Enums\LenderSlug::Macquarie->value,
            'logo' => 'lender-logo-macquarie',
            'business_name' => 'Macquarie Group Limited',
            'address' => [
                'street_number' => 'Level 4/63',
                'street_name' => 'Pirie',
                'street_type' => 'Street',
                'suburb' => 'Adelaide',
                'state' => 'South Australia',
                'postcode' => '5000',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::CommercialSecured,
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
        [
            'name' => 'Pepper',
            'slug' => Enums\LenderSlug::Pepper->value,
            'logo' => 'lender-logo-pepper',
            'business_name' => 'Pepper Money Limited',
            'address' => [
                'street_number' => '27/177',
                'street_name' => 'Pacific',
                'street_type' => 'Highway',
                'suburb' => 'North Sydney',
                'state' => 'New South Wales',
                'postcode' => '2060',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::CommercialSecured,
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
        [
            'name' => 'Metro',
            'slug' => Enums\LenderSlug::Metro->value,
            'logo' => 'lender-logo-metro',
            'business_name' => 'Metro Finance',
            'address' => [
                'street_number' => 'Level 14, 60',
                'street_name' => 'Caslereagh',
                'street_type' => 'Street',
                'suburb' => 'Sydney',
                'state' => 'New South Wales',
                'postcode' => '2000',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::CommercialSecured,
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
        [
            'name' => 'Capital',
            'slug' => Enums\LenderSlug::Capital->value,
            'logo' => 'lender-logo-capital',
            'business_name' => 'Capital Finance Australia',
            'address' => [
                'street_number' => 'Level 7, 530',
                'street_name' => 'Collins',
                'street_type' => 'Street',
                'suburb' => 'Melbourne',
                'state' => 'New South Wales',
                'postcode' => '3000',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'First Mac',
            'slug' => Enums\LenderSlug::FirstMac->value,
            'logo' => 'lender-logo-first-mac',
            'business_name' => 'Firstmac Asset Funding (Commercial) Pty Ltd',
            'address' => [
                'street_number' => 'Level 40, 123',
                'street_name' => 'Eagle',
                'street_type' => 'Street',
                'suburb' => 'Brisbane',
                'state' => 'Queensland',
                'postcode' => '4000',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
        [
            'name' => 'NAB',
            'slug' => Enums\LenderSlug::NAB->value,
            'logo' => 'lender-logo-nab',
            'business_name' => 'National Australia Bank Limited',
            'address' => [
                'street_number' => 'Level 28, 395',
                'street_name' => 'Bourke',
                'street_type' => 'Street',
                'suburb' => 'Melbourne',
                'state' => 'Victoria',
                'postcode' => '3000',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Westpac',
            'slug' => Enums\LenderSlug::Westpac->value,
            'logo' => 'lender-logo-westpac',
            'business_name' => 'Westpac Banking Group',
            'address' => [
                'street_number' => '1',
                'street_name' => 'King',
                'street_type' => 'Street',
                'suburb' => 'Concord West',
                'state' => 'New South Wales',
                'postcode' => '2138',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Plenti',
            'slug' => Enums\LenderSlug::Plenti->value,
            'logo' => 'lender-logo-plenti',
            'business_name' => 'Plenti RE Ltd',
            'address' => [
                'street_number' => 'Level 5/14',
                'street_name' => 'Martin',
                'street_type' => 'Place',
                'suburb' => 'Sydney',
                'state' => 'New South Wales',
                'postcode' => '2000',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::ConsumerSecured,
                Enums\LenderFeature::ConsumerUnsecured,
            ],
        ],
        [
            'name' => 'Liberty',
            'slug' => Enums\LenderSlug::Liberty->value,
            'logo' => 'lender-logo-liberty',
            'business_name' => 'Liberty Financial Pty Ltd',
            'address' => [
                'street_number' => 'Level 16/535',
                'street_name' => 'Bourke',
                'street_type' => 'Street',
                'suburb' => 'Melbourne',
                'state' => 'Victoria',
                'postcode' => '3000',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::CommercialSecured,
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
        [
            'name' => 'AMMF',
            'slug' => Enums\LenderSlug::AMMF->value,
            'logo' => 'lender-logo-ammf',
            'business_name' => 'Australian Motorcycle & Marine Finance',
            'address' => [
                'street_number' => '489-493',
                'street_name' => 'Victoria',
                'street_type' => 'Street',
                'suburb' => 'Wetherill Park',
                'state' => 'New South Wales',
                'postcode' => '2164',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::CommercialSecured,
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
        [
            'name' => 'AFS',
            'slug' => Enums\LenderSlug::AFS->value,
            'logo' => 'lender-logo-afs',
            'business_name' => 'Automotive Financial Services Pty Ltd',
            'address' => [
                'street_number' => 'Mezzanine Level, 310',
                'street_name' => 'Ann',
                'street_type' => 'Street',
                'suburb' => 'Brisbane City',
                'state' => 'Queensland',
                'postcode' => '4000',
                'country' => 'Australia',
            ],
            'features' => [],
        ],
        [
            'name' => 'Latitude',
            'slug' => Enums\LenderSlug::Latitude->value,
            'logo' => 'lender-logo-latitude',
            'business_name' => 'Latitude Financial Services',
            'address' => [
                'street_number' => '800',
                'street_name' => 'Collins',
                'street_type' => 'Street',
                'suburb' => 'Docklands',
                'state' => 'Victoria',
                'postcode' => '3008',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::ConsumerUnsecured,
            ],
        ],
        [
            'name' => 'Wisr',
            'slug' => Enums\LenderSlug::Wisr->value,
            'logo' => 'lender-logo-wisr',
            'business_name' => 'Wisr Finance Pty Ltd',
            'address' => [
                'street_number' => 'Level 4/55',
                'street_name' => 'Harrington',
                'street_type' => 'Street',
                'suburb' => 'Sydney',
                'state' => 'New South Wales',
                'postcode' => '2000',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::ConsumerSecured,
                Enums\LenderFeature::ConsumerUnsecured,
            ],
        ],
        [
            'name' => 'Resimac',
            'slug' => Enums\LenderSlug::Resimac->value,
            'logo' => 'lender-logo-resimac',
            'business_name' => 'Resimac Group Ltd',
            'address' => [
                'street_number' => 'Level 9/45',
                'street_name' => 'Clarence',
                'street_type' => 'Street',
                'suburb' => 'Sydney',
                'state' => 'New South Wales',
                'postcode' => '2000',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Morris',
            'slug' => Enums\LenderSlug::Morris->value,
            'logo' => 'lender-logo-morris',
            'business_name' => 'Morris Finance Ltd',
            'address' => [
                'street_number' => 'Level 7/60',
                'street_name' => 'Moorabool',
                'street_type' => 'Street',
                'suburb' => 'Geelong',
                'state' => 'Victoria',
                'postcode' => '3220',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Society One',
            'slug' => Enums\LenderSlug::SocietyOne->value,
            'logo' => 'lender-logo-society',
            'business_name' => 'Society One Asset Finance',
            'address' => [
                'street_number' => 'Level 10/309',
                'street_name' => 'George',
                'street_type' => 'Street',
                'suburb' => 'Sydney',
                'state' => 'New South Wales',
                'postcode' => '2000',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::ConsumerUnsecured,
            ],
        ],
        [
            'name' => 'Now Finance',
            'slug' => Enums\LenderSlug::NowFinance->value,
            'logo' => 'lender-logo-now-finance',
            'business_name' => 'Now Finance Group Pty Ltd',
            'address' => [
                'street_number' => '3/468',
                'street_name' => 'St Kilda',
                'street_type' => 'Road',
                'suburb' => 'Melbourne',
                'state' => 'Victoria',
                'postcode' => '3004',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::ConsumerUnsecured,
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
        [
            'name' => 'Dynamoney',
            'slug' => Enums\LenderSlug::Dynamoney->value,
            'logo' => 'lender-logo-dynamoney',
            'business_name' => 'Dynamoney Funding Pty Ltd',
            'address' => [
                'street_number' => '4/333',
                'street_name' => 'George',
                'street_type' => 'Sreet',
                'suburb' => 'Sydney',
                'state' => 'New South Wales',
                'postcode' => '2000',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Flexi Commercial',
            'slug' => Enums\LenderSlug::FlexiCommercial->value,
            'logo' => 'lender-logo-flexicomm',
            'business_name' => 'Flexicommerical Pty Ltd',
            'address' => [
                'street_number' => 'Level 1/121',
                'street_name' => 'Harrington',
                'street_type' => 'Street',
                'suburb' => 'Sydney',
                'state' => 'New South Wales',
                'postcode' => '2000',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Selfco Leasing',
            'slug' => Enums\LenderSlug::SelfcoLeasing->value,
            'logo' => 'lender-logo-selfco',
            'business_name' => 'Specialist Equipment Leasing Finance Company',
            'address' => [
                'street_number' => '25',
                'street_name' => 'Solent',
                'street_type' => 'Curcuit',
                'suburb' => 'Baulkham Hills',
                'state' => 'New South Wales',
                'postcode' => '2153',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Finance One',
            'slug' => Enums\LenderSlug::FinanceOne->value,
            'logo' => 'lender-logo-financeone',
            'business_name' => 'Finance One',
            'address' => [
                'street_number' => '125',
                'street_name' => 'Dalrymple',
                'street_type' => 'Road',
                'suburb' => 'Garbutt',
                'state' => 'Queensland',
                'postcode' => '4814',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::ConsumerSecured,
                Enums\LenderFeature::CommercialSecured,
            ],
        ],
        [
            'name' => 'Money Place',
            'slug' => Enums\LenderSlug::MoneyPlace->value,
            'logo' => 'lender-logo-moneyplace',
            'business_name' => 'Money Place Assets Pty Ltd',
            'address' => [
                'street_number' => 'Level 16/535',
                'street_name' => 'Bourke',
                'street_type' => 'Street',
                'suburb' => 'Melbourne',
                'state' => 'Victoria',
                'postcode' => '3000',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::ConsumerUnsecured,
            ],
        ],
        [
            'name' => 'Money 3',
            'slug' => Enums\LenderSlug::Money3->value,
            'logo' => 'lender-logo-money',
            'business_name' => 'Money3 Loans Pty Ltd',
            'address' => [
                'street_number' => 'Level 1, 40',
                'street_name' => 'Graduate',
                'street_type' => 'Road',
                'suburb' => 'Bundoora',
                'state' => 'Victoria',
                'postcode' => '3083',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
        [
            'name' => 'Alex Bank',
            'slug' => Enums\LenderSlug::AlexBank->value,
            'logo' => 'lender-logo-alexbank',
            'business_name' => 'Alex Bank Pty Ltd',
            'address' => [
                'street_number' => 'GPO Box 3',
                'suburb' => 'Melbourne',
                'state' => 'Victoria',
                'postcode' => '3001',
                'country' => 'Australia',
            ],
            'features' => [
                Enums\LenderFeature::ConsumerSecured,
            ],
        ],
    ];
}
