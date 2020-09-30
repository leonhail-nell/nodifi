<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

$resource = 'loans';

return array(
    [
        "id" => "1",
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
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
        "id" => "2",
        'resource' => $resource,
        "field_id" => "2-1", // 'lead_purpose',
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "2-2", "2-3", "2-4", "2-5", "2-6" ]
        ]
    ],

    [
        "id" => "3",
        'resource' => $resource,
        "field_id" => "2-2", // 'lead_loan_amount',
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "2-2", "2-3", "2-4", "2-5", "2-6" ]
        ]
    ],

    [
        "id" => "4",
        'resource' => $resource,
        "field_id" => "2-3", // 'client_ideal_repayment',
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "2-2", "2-3", "2-4", "2-5", "2-6" ]
        ]
    ],

    [
        "id" => "5",
        'resource' => $resource,
        "field_id" => "2-4", // 'requested_payment_frequency',
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "2-2", "2-3", "2-4", "2-5", "2-6" ]
            ]
    ],

    [
        "id" => "6",
        'resource' => $resource,
        "field_id" => "2-17", // 'submission_comments',
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "2-2", "2-3", "2-4", "2-5", "2-6" ]
        ]
    ],

    [
        "id" => "7",
        'resource' => $resource,
        "field_id" => "2-18", // 'sale_type',
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "2-2", "2-3", "2-4", "2-5", "2-6" ]
        ]
    ],

    [
        "id" => "8",
        'resource' => $resource,
        "field_id" => "2-19", // 'sum_purchase_price',
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "2-2", "2-3", "2-4", "2-5", "2-6" ]
        ]
    ]
);