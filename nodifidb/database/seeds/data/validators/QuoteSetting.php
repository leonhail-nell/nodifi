<?php

$resource = 'quote-settings';

return [
    [
        'id'        => '1',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-1', // active
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id'        => '2',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-1', // active
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:1,0',
        ],
    ],
    [
        'id'        => '3',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-2', // name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '4',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-2', // name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '5',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-3', // loan_product
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '6',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-3', // loan_product
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '7',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-4', // amount_required
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id'        => '8',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-5', // term_requested
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '9',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-5', // term_requested
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '10',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-6', // balloon_requested
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id'        => '11',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-7', // asset_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '12',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-7', // asset_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '13',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-8', // sub_asset_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '14',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-8', // sub_asset_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '15',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-9', // vendor_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '16',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-9', // vendor_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '17',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-10', // vehicle_condition
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '18',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-10', // vehicle_condition
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '19',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-11', // vehicle_year
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '20',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-11', // vehicle_year
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '21',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-12', // nvic
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '22',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-12', // nvic
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '23',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-13', // trade_low
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id'        => '24',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-14', // trade_value
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id'        => '25',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-15', // retail_value
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id'        => '26',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-16', // applicant_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '27',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-16', // applicant_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '28',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-17', // residential_status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '29',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-17', // residential_status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '30',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-18', // employment_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '31',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-18', // employment_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '32',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-19', // credit_history
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '33',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-19', // credit_history
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '34',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-20', // requested_broker_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '35',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-20', // requested_broker_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '36',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-21', // requested_writing_rate
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '37',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-21', // requested_writing_rate
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '38',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-22', // term_current_employment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '39',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-22', // term_current_employment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '40',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-23', // previous_bankrupt
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '41',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-23', // previous_bankrupt
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '42',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-24', // vehicle_purchase_price
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id'        => '43',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-25', // deposit
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id'        => '44',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-26', // term_current_residential
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '45',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-26', // term_current_residential
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '46',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-27', // payout_amount
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id'        => '47',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-28', // business_in_operation_term
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '48',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-28', // business_in_operation_term
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '49',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-29', // abn_registered_term
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '50',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-29', // abn_registered_term
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '51',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-30', // gst_registered_term
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '52',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-30', // gst_registered_term
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '53',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-31', // term_previous_residential
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '54',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-31', // term_previous_residential
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '55',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-32', // term_previous_employment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '56',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-32', // term_previous_employment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '57',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-33', // gap_between_jobs
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '58',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-33', // gap_between_jobs
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '59',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-34', // vehicle_make
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '60',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-34', // vehicle_make
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '61',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-35', // vehicle_model
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '62',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-35', // vehicle_model
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '63',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-36', // vehicle_variant
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '64',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-36', // vehicle_variant
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '65',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-37', // vehicle_series
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '66',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-37', // vehicle_series
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '67',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-38', // vehicle_transmission
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '68',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-38', // vehicle_transmission
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '69',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-39', // vehicle_fuel_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '70',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-39', // vehicle_fuel_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '71',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-40', // vehicle_body_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '72',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-40', // vehicle_body_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '73',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-41', // vehicle_glasses_description
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '74',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-41', // vehicle_glasses_description
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '75',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-42', // vehicle_doors
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '76',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-42', // vehicle_doors
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '77',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-43', // vehicle_gross_mass
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '78',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-43', // vehicle_gross_mass
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '79',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-44', // vehicle_rrp
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '80',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-44', // vehicle_rrp
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '81',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-45', // business_income_verification_method
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '82',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-45', // business_income_verification_method
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '83',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-46', // status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '84',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-46', // status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '85',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-47', // date_of_birth
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id'        => '86',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-48', // description
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '87',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-48', // description
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '88',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-49', // credit_score_range
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '89',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-49', // credit_score_range
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '90',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-50', // payment_terms
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '91',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-50', // payment_terms
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '92',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-51', // customer_discount_rate
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id'        => '93',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-51', // customer_discount_rate
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '94',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-1', // active
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '95',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-4', // amount_required
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '96',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-6', // balloon_requested
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '97',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-13', // trade_low
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '98',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-14', // trade_value
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '99',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-15', // retail_value
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '100',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-24', // vehicle_purchase_price
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '101',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-25', // deposit
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '102',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-27', // payout_amount
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '103',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-47', // date_of_birth
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id'        => '104',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-53', // template
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '105',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '44-3', // loan_product
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.loan_products')),
        ],
    ],
    [
        'id'        => '106',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-5', // term_requested
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.preferred_loan_terms')),
        ],
    ],
    [
        'id'        => '107',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-50', // payment_terms
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.payment_terms')),
        ],
    ],
    [
        'id'        => '108',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-17', // residential_status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.residential_situations')),
        ],
    ],
    [
        'id'        => '109',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-18', // employment_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.employment_job_statuses')),
        ],
    ],
    [
        'id'        => '110',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-19', // credit_history
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.credit_statuses')),
        ],
    ],
    [
        'id'        => '111',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-45', // business_income_verification_method
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.income_verification_methods')),
        ],
    ],
    [
        'id'        => '112',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-7', // asset_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.asset_types')),
        ],
    ],
    [
        'id'        => '113',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-9', // vendor_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.sale_types')),
        ],
    ],
    [
        'id'        => '114',
        'resource'  => $resource,
        'active'    => 1,
        'strict'    => '1',
        'level'     => 'field',
        'field_id'  => '44-10', // vehicle_condition
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.conditions')),
        ],
    ],
];
