<?php

return [

    /*
    |__________________________________________________________________________
    | Default values to be seeded once user is registered
    |__________________________________________________________________________
    |
    |
    */

    'templates'  => [
            [
            'template_id'    =>  'consumer_owner',
            'permissions' => [
                'can_select_quote_consumer_asset'
            ],
            'settings'    => [
                'active'                             => 1,
                'name'                               => 'Consumer New MV Property Owner',
                'loan_product'                       => 'Consumer Asset',
                'asset_type'                         => 'Motor Vehicle',
                'vendor_type'                        => 'Dealer',
                'vehicle_condition'                  => 'New',
                'vehicle_year'                       => 2021,
                'vehicle_purchase_price'             => 50000,
                'deposit'                            => 0,
                'trade_value'                        => 0,
                'payout_amount'                      => 0,
                'amount_required'                    => 50000,
                'balloon_requested'                  => 0,
                'term_requested'                     => 60,
                'date_of_birth'                      => '1980-01-01',
                'residential_status'                 => 'Mortgage - Owner Occupied',
                'employment_type'                    => 'Full-Time',
                'credit_history'                     => 'No Infringements',
                'previous_bankrupt'                  => 'No',
                'credit_score_range'                 => 0,
                'requested_broker_fee'               => 2500,
                'customer_discount_rate'             => 0,
                'template'                           => '1',
            ]
        ],
        [
            'template_id'    =>  'consumer_renter',
            'permissions' => [
                'can_select_quote_consumer_asset',
            ],
            'settings'    => [
                'active'                             => 1,
                'name'                               => 'Consumer 5yo Used MV Renter',
                'loan_product'                       => 'Consumer Asset',
                'asset_type'                         => 'Motor Vehicle',
                'vendor_type'                        => 'Dealer',
                'vehicle_condition'                  => 'Used',
                'vehicle_year'                       => 2016,
                'vehicle_purchase_price'             => 30000,
                'deposit'                            => 0,
                'trade_value'                        => 0,
                'payout_amount'                      => 0,
                'amount_required'                    => 30000,
                'balloon_requested'                  => 0,
                'term_requested'                     => 60,
                'date_of_birth'                      => '1990-01-01',
                'residential_status'                 => 'Renter - Agent',
                'employment_type'                    => 'Full-Time',
                'credit_history'                     => 'No Infringements',
                'previous_bankrupt'                  => 'No',
                'credit_score_range'                 => 0,
                'requested_broker_fee'               => 2500,
                'customer_discount_rate'             => 0,
                'template'                           => '1',
            ]
        ],
        [
            'template_id'    =>  'commercial_rigid',
            'permissions'  => [
                'can_select_quote_commercial_asset'
            ],
            'settings'     =>  [
                'active'                             => 1,
                'name'                               => 'Commercial New Rigid Truck',
                'loan_product'                       => 'Commercial Asset',
                'asset_type'                         => 'Heavy Vehicles',
                'sub_asset_type'                     => 'Rigid Truck (> 4.5t)',
                'vendor_type'                        => 'Dealer',
                'vehicle_condition'                  => 'New',
                'vehicle_year'                       => 2021,
                'vehicle_purchase_price'             => 50000,
                'deposit'                            => 0,
                'trade_value'                        => 0,
                'payout_amount'                      => 0,
                'amount_required'                    => 50000,
                'balloon_requested'                  => 0,
                'term_requested'                     => 60,
                'payment_terms'                      => 'In Arrears',
                'business_income_verification_method'=> 'Full Documentation',
                'residential_status'                 => 'Mortgage - Owner Occupied',
                'employment_type'                    => 'Self-Employed - Company',
                'credit_history'                     => 'No Infringements',
                'abn_registered_term'                => '2019-01-01',
                'gst_registered_term'                => '2019-01-01',
                'requested_writing_rate'             => 15,
                'previous_bankrupt'                  => 'No',
                'credit_score_range'                 => 0,
                'requested_broker_fee'               => 2500,
                'template'                           => '1',
            ]
        ],
        [
            'template_id'    =>  'commercial_new_car',
            'permissions'    => [
                'can_select_quote_commercial_asset'
            ],
            'settings'       => [
                'active'                             => 1,
                'name'                               => 'Commercial New Car',
                'loan_product'                       => 'Commercial Asset',
                'asset_type'                         => 'Motor Vehicle',
                'vendor_type'                        => 'Dealer',
                'vehicle_condition'                  => 'New',
                'vehicle_year'                       => 2021,
                'vehicle_purchase_price'             => 50000,
                'deposit'                            => 0,
                'trade_value'                        => 0,
                'payout_amount'                      => 0,
                'amount_required'                    => 50000,
                'balloon_requested'                  => 0,
                'term_requested'                     => 60,
                'payment_terms'                      => 'In Arrears',
                'business_income_verification_method'=> 'Full Documentation',
                'residential_status'                 => 'Mortgage - Owner Occupied',
                'employment_type'                    => 'Self-Employed - Company',
                'credit_history'                     => 'No Infringements',
                'abn_registered_term'                => '2019-01-01',
                'gst_registered_term'                => '2019-01-01',
                'requested_writing_rate'             => 15,
                'previous_bankrupt'                  => 'No',
                'credit_score_range'                 => 0,
                'requested_broker_fee'               => 2500,
                'template'                           => '1',
            ]
        ]
    ]
];
