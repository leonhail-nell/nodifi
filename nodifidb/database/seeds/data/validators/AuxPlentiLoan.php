<?php

$resource = 'aux-plenti-loans';

return array(
    [
        "id" => "1",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "53-1", // customer_reason
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "2",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "53-2", // customer_reason_explanation
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "3",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "53-3", // customer_paid_method_when_loan_due
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "4",
        "resource" => $resource,
        'active' => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "53-1", // customer_reason
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', config('values.lenders.plenti.customer_reason'))
        ]
    ],
    [
        "id" => "5",
        "resource" => $resource,
        'active' => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "53-3", // customer_paid_method_when_loan_due
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', config('values.lenders.plenti.customer_paid_method_when_loan_due'))
        ]
    ],
    [
        "id" => "6",
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'record',
        'validator' => 'RelatedRequired',
        'data' => [
            "related" => [
                "relationship" => "source",
                "min" => 1,
                "max" => 1
            ]
        ]
    ],
    [
        "id" => "7",
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'record',
        'validator' => 'PolymorphicAllowedTypes',
        'data' => [
            "related" => [
                "relationship" => "source",
                "resources" => ["applications","loans"]
            ]
        ]
    ]
  
);
