<?php

return [
    'default_fees' => [
        'novated_lease' => [
            [
                'minimum_naf' => 0,
                'maximum_naf' => null,
                'fee_paid' => 500,
            ],
        ],
        'personal_loan' => [
            [
                'minimum_naf' => 0,
                'maximum_naf' => 24_000,
                'fee_paid' => 220,
            ],
            [
                'minimum_naf' => 24_001,
                'maximum_naf' => null,
                'fee_paid' => 330,
            ],
        ],
        'commercial_asset' => [
            [
                'minimum_naf' => 0,
                'maximum_naf' => 24_000,
                'fee_paid' => 220,
            ],
            [
                'minimum_naf' => 24_001,
                'maximum_naf' => 49_000,
                'fee_paid' => 330,
            ],
            [
                'minimum_naf' => 49_001,
                'maximum_naf' => 99_000,
                'fee_paid' => 440,
            ],
            [
                'minimum_naf' => 99_001,
                'maximum_naf' => null,
                'fee_paid' => 550,
            ],
        ],
        'consumer_asset' => [
            [
                'minimum_naf' => 0,
                'maximum_naf' => 24_000,
                'fee_paid' => 220,
            ],
            [
                'minimum_naf' => 24_001,
                'maximum_naf' => 49_000,
                'fee_paid' => 330,
            ],
            [
                'minimum_naf' => 49_001,
                'maximum_naf' => 99_000,
                'fee_paid' => 440,
            ],
            [
                'minimum_naf' => 99_001,
                'maximum_naf' => null,
                'fee_paid' => 550,
            ],
        ],
        'business_funding' => [
            [
                'minimum_naf' => 0,
                'maximum_naf' => 24_000,
                'fee_paid' => 220,
            ],
            [
                'minimum_naf' => 24_001,
                'maximum_naf' => 49_000,
                'fee_paid' => 330,
            ],
            [
                'minimum_naf' => 49_001,
                'maximum_naf' => 99_000,
                'fee_paid' => 440,
            ],
            [
                'minimum_naf' => 99_001,
                'maximum_naf' => null,
                'fee_paid' => 550,
            ],
        ],
        'commercial_asset_copilot' => [
            [
                'amount' => 50,
                'maximum' => null,
            ],
        ],
        'commercial_asset_copilot_processing' => [
            [
                'minimum_naf' => 0,
                'maximum_naf' => null,
                'fee_paid' => 440,
            ],
        ],
    ],
    'additional_fees' => [
        'commercial_asset_copilot_processing' => [
            'complex_deal_fee' => 220,
            'private_sale_fee' => 100,
            'application_taking_fee' => 220,
        ],
    ],

    'hub_ids_direct_opportunity_creation' => array_filter(explode(',', env('HUBS_NODIFICRM_OPPORTUNITY_CREATION', '') ?: '')),
];
