<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

$resource = 'loans';

return array(
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'commercial_child_parts_reference_business_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => [
                "kinds" => [ "2-2", "2-3", "2-4", "2-6" ]
            ],
            "related" => [
                "relationship" => "childParts",
                "min" => 1,
                "max" => null,
                "kinds" => [ "3-10" ]
            ]
        ]
    ],

    [
        'resource' => $resource,
        'field' => 'lead_purpose',
        'strict' => '0',
        'level' => 'field',
        'name' => 'lead_purpose_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "2-2", "2-3", "2-4", "2-5", "2-6" ]
        ]
    ],

    [
        'resource' => $resource,
        'field' => 'lead_loan_amount',
        'strict' => '0',
        'level' => 'field',
        'name' => 'lead_loan_amount_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "2-2", "2-3", "2-4", "2-5", "2-6" ]
        ]
    ],

    [
        'resource' => $resource,
        'field' => 'client_ideal_repayment',
        'strict' => '0',
        'level' => 'field',
        'name' => 'client_ideal_repayment_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "2-2", "2-3", "2-4", "2-5", "2-6" ]
        ]
    ],

    [
        'resource' => $resource,
        'field' => 'requested_payment_frequency',
        'strict' => '0',
        'level' => 'field',
        'name' => 'requested_payment_frequency_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "2-2", "2-3", "2-4", "2-5", "2-6" ]
            ]
    ],

    [
        'resource' => $resource,
        'field' => 'submission_comments',
        'strict' => '0',
        'level' => 'field',
        'name' => 'submission_comments_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "2-2", "2-3", "2-4", "2-5", "2-6" ]
        ]
    ],

    [
        'resource' => $resource,
        'field' => 'sale_type',
        'strict' => '0',
        'level' => 'field',
        'name' => 'sale_type_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "2-2", "2-3", "2-4", "2-5", "2-6" ]
        ]
    ],

    [
        'resource' => $resource,
        'field' => 'sum_purchase_price',
        'strict' => '0',
        'level' => 'field',
        'name' => 'sum_purchase_price_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "2-2", "2-3", "2-4", "2-5", "2-6" ]
        ]
    ]
);