<?php

$resource = 'quote-settings';

return array(
    [
        'id'        => '1',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-1', // active
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric|in:1,0',
        ]
    ],
    [
        'id'        => '2',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-2', // loan_product
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '3',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-3', // amount_required
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ]
    ],
    [
        'id'        => '4',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-4', // term_requested
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '5',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-5', // balloon_requested
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ]
    ],
    [
        'id'        => '6',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-6', // asset_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '7',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-7', // sub_asset_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '8',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-8', // vendor_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '9',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-9', // vehicle_condition
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '10',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-10', // vehicle_year
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '11',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-11', // nvic
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '12',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-12', // trade_low
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ]
    ],
    [
        'id'        => '13',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-13', // trade_value
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ]
    ],
    [
        'id'        => '14',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-14', // retail_value
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ]
    ],
    [
        'id'        => '15',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-15', // applicant_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '16',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-16', // residential_status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '17',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-17', // employment_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '18',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-18', // credit_history
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '19',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-19', // requested_broker_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '20',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-20', // requested_writing_rate
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '21',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-21', // term_current_employment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '22',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-22', // previous_bankrupt
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '23',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-23', // vehicle_purchase_price
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ]
    ],
    [
        'id'        => '24',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-24', // deposit
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ]
    ],
    [
        'id'        => '25',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-25', // cheapest_payment_id_ref
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ]
    ],
    [
        'id'        => '26',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-26', // biggest_earn_id
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ]
    ],
    [
        'id'        => '27',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-27', // term_current_residential
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '28',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-28', // payout_amount
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ]
    ],
    [
        'id'        => '29',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-29', // business_in_operation_term
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '30',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-30', // abn_registered_term
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '31',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-31', // gst_registered_term
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '32',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-32', // term_previous_residential
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '33',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-33', // term_previous_employment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '34',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-34', // gap_between_jobs
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '35',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-35', // vehicle_make
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '36',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-36', // vehicle_model
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '37',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-37', // vehicle_variant
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '38',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-38', // vehicle_series
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '39',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-39', // vehicle_transmission
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '40',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-40', // vehicle_fuel_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '41',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-41', // vehicle_body_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '42',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-42', // vehicle_glasses_description
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '43',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-43', // vehicle_doors
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '44',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-44', // vehicle_gross_mass
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '45',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-45', // vehicle_rrp
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '46',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-46', // selected_lender
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '47',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-47', // quoted_alternative_lender
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '48',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-48', // business_income_verification_method
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '49',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-49', // status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '50',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-50', // applicant1_firstname
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '51',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-51', // applicant1_lastname
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '52',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-52', // date_of_birth
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ]
    ],
    [
        'id'        => '53',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-53', // legal_entity_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '54',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-54', // description
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '55',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-55', // credit_score_range
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '56',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-56', // payment_terms
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '57',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-57', // preferred_call_time
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '58',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-58', // email
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '59',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-59', // mobile
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '60',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-60', // postcode
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
    [
        'id'        => '61',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-61', // customer_discount_rate
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ]
    ],
);