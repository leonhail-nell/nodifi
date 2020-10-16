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
                "kinds" => ["2-2", "2-3", "2-4", "2-6"]
            ],
            "related" => [
                "relationship" => "childParts",
                "min" => 1,
                "max" => null,
                "kinds" => ["3-10"]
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
            "kinds" => ["2-2", "2-3", "2-4", "2-5", "2-6"]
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
            "kinds" => ["2-2", "2-3", "2-4", "2-5", "2-6"]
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
            "kinds" => ["2-2", "2-3", "2-4", "2-5", "2-6"]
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
            "kinds" => ["2-2", "2-3", "2-4", "2-5", "2-6"]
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
            "kinds" => ["2-2", "2-3", "2-4", "2-5", "2-6"]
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
            "kinds" => ["2-2", "2-3", "2-4", "2-5", "2-6"]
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
            "kinds" => ["2-2", "2-3", "2-4", "2-5", "2-6"]
        ]
    ],
    [
        "id" => "9",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-1", // lead_purpose"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "10",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-1", // lead_purpose"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "11",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-1", // lead_purpose"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "12",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-2", // lead_loan_amount"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "13",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-2", // lead_loan_amount"
        "validator" => "Laravel",
        "data" => [
            "rule" => "numeric"
        ]
    ],
    [
        "id" => "14",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-3", // client_ideal_repayment"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "15",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-3", // client_ideal_repayment"
        "validator" => "Laravel",
        "data" => [
            "rule" => "numeric"
        ]
    ],
    [
        "id" => "16",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-4", // requested_payment_frequency"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "17",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-4", // requested_payment_frequency"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "18",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-4", // requested_payment_frequency"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "19",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-5", // quoted_lender_selected"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "20",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-5", // quoted_lender_selected"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:100"
        ]
    ],
    [
        "id" => "21",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-6", // quoted_term_months"
        "validator" => "Laravel",
        "data" => [
            "rule" => "integer"
        ]
    ],
    [
        "id" => "22",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-7", // quoted_monthly_payments"
        "validator" => "Laravel",
        "data" => [
            "rule" => "numeric"
        ]
    ],
    [
        "id" => "23",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-8", // quoted_payment_terms"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "24",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-8", // quoted_payment_terms"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:50"
        ]
    ],
    [
        "id" => "25",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-9", // quoted_naf"
        "validator" => "Laravel",
        "data" => [
            "rule" => "numeric"
        ]
    ],
    [
        "id" => "26",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-10", // quoted_balloon"
        "validator" => "Laravel",
        "data" => [
            "rule" => "numeric"
        ]
    ],
    [
        "id" => "27",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-11", // quoted_base_rate"
        "validator" => "Laravel",
        "data" => [
            "rule" => "integer"
        ]
    ],
    [
        "id" => "28",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-12", // quoted_customer_rate"
        "validator" => "Laravel",
        "data" => [
            "rule" => "integer"
        ]
    ],
    [
        "id" => "29",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-13", // quoted_broker_commission_inc_gst"
        "validator" => "Laravel",
        "data" => [
            "rule" => "numeric"
        ]
    ],
    [
        "id" => "30",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-14", // quoted_bank_fees"
        "validator" => "Laravel",
        "data" => [
            "rule" => "numeric"
        ]
    ],
    [
        "id" => "31",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-15", // quoted_broker_fee"
        "validator" => "Laravel",
        "data" => [
            "rule" => "numeric"
        ]
    ],
    [
        "id" => "32",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-16", // quoted_account_fee"
        "validator" => "Laravel",
        "data" => [
            "rule" => "numeric"
        ]
    ],
    [
        "id" => "33",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-17", // submission_comments"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "34",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-17", // submission_comments"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "35",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-18", // sale_type"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "36",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-18", // sale_type"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "37",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-18", // sale_type"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "38",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-19", // sum_purchase_price"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "39",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-19", // sum_purchase_price"
        "validator" => "Laravel",
        "data" => [
            "rule" => "numeric"
        ]
    ],
    [
        "id" => "40",
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'ChildKindRequired',
        'data' => []
    ],
    [
        "id" => "41",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-1", // lead_purpose
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "42",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-2", // lead_loan_amount
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "43",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-3", // client_ideal_repayment
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "44",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-4", // requested_payment_frequency
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "45",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-5", // quoted_lender_selected
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "46",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-6", // quoted_term_months
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "47",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-7", // quoted_monthly_payments
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "48",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-8", // quoted_payment_terms
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "49",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-9", // quoted_naf
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "50",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-10", // quoted_balloon
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "51",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-11", // quoted_base_rate
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "52",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-12", // quoted_customer_rate
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "53",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-13", // quoted_broker_commission_inc_gst
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "54",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-14", // quoted_bank_fees
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "55",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-15", // quoted_broker_fee
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "56",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-16", // quoted_account_fee
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "57",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-17", // submission_comments
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "58",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-18", // sale_type
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "59",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-19", // sum_purchase_price
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "60",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-1", // lead_purpose
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', config('values.lead_purposes'))
        ]
    ],
    [
        "id" => "61",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-4", // requested_payment_frequency
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', config('values.limited_frequencies'))
        ]
    ],
    [
        "id" => "62",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-18", // sale_type
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', config('values.sale_types'))
        ]
    ],
    [
        "id" => "63",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-1", // lead_purpose
        "validator" => "Laravel",
        "data" => [
            "rule" => "sometimes"
        ]
    ],
    [
        "id" => "64",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-4", // requested_payment_frequency
        "validator" => "Laravel",
        "data" => [
            "rule" => "sometimes"
        ]
    ],
    [
        "id" => "65",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "2-18", // sale_type
        "validator" => "Laravel",
        "data" => [
            "rule" => "sometimes"
        ]
    ],
);
