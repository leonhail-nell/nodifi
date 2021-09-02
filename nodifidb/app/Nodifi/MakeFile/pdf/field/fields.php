<?php

return

[
    'Quote PDF' => [

         'Preferred Loan Requirements' => [

                'loan_product' => [
                    'type' => 'string',
                    'label' => 'Loan Type'
                ],
                'term_requested' => [
                    'type' => 'string',
                    'label' => 'Loan Term'
                ],
                'payment_terms' => [
                    'type' => 'string',
                    'label' => 'Payment Terms'
                ],
                'balloon_requested' => [
                    'type' => 'money',
                    'label' => 'Balloon'
                ],
                'vehicle_purchase_price' => [
                    'type' => 'money',
                    'label' => 'Purchase Price'
                ],
                'payout_amount' => [
                    'type' => 'money',
                    'label' => 'Deposit / Trade'
                ],
                'amount_required' => [
                    'type' => 'money',
                    'label' => 'Loan Amount'
                ],
            ],

            'Purchase Details' => [

                'asset_type' => [
                    'type' => 'string',
                    'label' => 'Asset Type'
                ],
                'vendor_type' => [
                    'type' => 'string',
                    'label' => 'Vendor Type'
                ],
                'vehicle_condition' => [
                    'type' => 'string',
                    'label' => 'Condition'
                ],
                'vehicle_year' => [
                    'type' => 'string',
                    'label' => 'Year'
                ],
                'vehicle_make' => [
                    'type' => 'string',
                    'label' => 'Make'
                ],
                'vehicle_variant' => [
                    'type' => 'string',
                    'label' => 'Variant'
                ],
                'nvic' => [
                    'type' => 'string',
                    'label' => 'NVIC Number'
                ],
            ],

            'Key Information' => [
                'business_income_verification_method' => [
                    'type' => 'string',
                    'label' => 'Income Verification'
                ],
                'abn_registered_term' => [
                    'type' => 'date',
                    'label' => 'ABN Reg. Date'
                ],
                'gst_registered_term' => [
                    'type' => 'date',
                    'label' => 'GST Reg. Date'
                ],
                'residential_status' => [
                    'type' => 'string',
                    'label' => 'Residential Status'
                ],
                'employment_type' => [
                    'type' => 'string',
                    'label' => 'Employment Type'
                ],
                'credit_history' => [
                    'type' => 'string',
                    'label' => 'Credit History'
                ],
                'previous_bankrupt' => [
                    'type' => 'string',
                    'label' => 'Previous Bankrupt'
                ],
                'credit_score_range' => [
                    'type' => 'string',
                    'label' => 'Est. Comp Credit Score'
                ],
            ]

    ],

    'Application PDF' => [
        'Detailed Information' => [
            'Personal' => [
                'first_name' => 'string',
                'middle_name' => 'string',
                'last_name' => 'string',
                'date_of_birth' => 'date',
                'mobile_phone' => 'string',
                'other_phone' => 'string',
                'email' => 'string',
                'gender' => 'string',
                'marital_status' => 'string',
                'number_of_dependants' => 'string',
                'age_of_dependants' => 'string',
            ],
            'Identification' => [
                'drivers_licence_state' => 'string',
                'drivers_licence_number' => 'string',
                'drivers_licence_card_number' => 'string',
                'drivers_licence_expiry' => 'date',
                'medicare_number' => 'string',
                'primary_country_of_citizenship' => 'string',
                'secondary_country_of_citizenship' => 'string',
                'visa' => 'string',
                'visa_expiry_date' => 'date',
                'visa_expiry_date' => 'date',
            ],
            'Credit History' => [
                'credit_status' => 'string',
                'previous_bankrupt' => 'string',
                'bankruptcy_status' => 'string',
                'bankruptcy_declared_date' => 'date',
                'bankruptcy_discharged_date' => 'date',
            ]
        ]
       
    ]

];