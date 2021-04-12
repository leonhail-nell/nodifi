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
        'field_id'  => '44-2', // name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '3',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-3', // loan_product
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '4',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-4', // amount_required
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ]
    ],
    [
        'id'        => '5',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-5', // term_requested
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '6',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-6', // balloon_requested
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ]
    ],
    [
        'id'        => '7',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-7', // asset_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '8',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-8', // sub_asset_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '9',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-9', // vendor_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '10',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-10', // vehicle_condition
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '11',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-11', // vehicle_year
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '12',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-12', // nvic
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '13',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-13', // trade_low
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
        'field_id'  => '44-14', // trade_value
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
        'field_id'  => '44-15', // retail_value
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ]
    ],
    [
        'id'        => '16',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-16', // applicant_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '17',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-17', // residential_status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '18',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-18', // employment_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '19',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-19', // credit_history
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '20',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-20', // requested_broker_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '21',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-21', // requested_writing_rate
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '22',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-22', // term_current_employment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '23',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-23', // previous_bankrupt
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '24',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-24', // vehicle_purchase_price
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
        'field_id'  => '44-25', // deposit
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
        'field_id'  => '44-26', // term_current_residential
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '27',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-27', // payout_amount
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ]
    ],
    [
        'id'        => '28',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-28', // business_in_operation_term
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '29',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-29', // abn_registered_term
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '30',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-30', // gst_registered_term
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '31',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-31', // term_previous_residential
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '32',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-32', // term_previous_employment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '33',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-33', // gap_between_jobs
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '34',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-34', // vehicle_make
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '35',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-35', // vehicle_model
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '36',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-36', // vehicle_variant
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '37',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-37', // vehicle_series
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '38',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-38', // vehicle_transmission
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '39',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-39', // vehicle_fuel_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '40',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-40', // vehicle_body_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '41',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-41', // vehicle_glasses_description
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '42',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-42', // vehicle_doors
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '43',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-43', // vehicle_gross_mass
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '44',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-44', // vehicle_rrp
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '45',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-45', // business_income_verification_method
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '46',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-46', // status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '47',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-47', // date_of_birth
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ]
    ],
    [
        'id'        => '48',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-48', // description
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '49',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-49', // credit_score_range
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '50',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-50', // payment_terms
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
    [
        'id'        => '51',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-51', // customer_discount_rate
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string|nullable',
        ]
    ],
);