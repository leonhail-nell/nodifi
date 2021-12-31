<?php

$resource = 'aux-now-finance-expenses';

return array(
    [
        "id" => "1",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "59-1", // accommodations_payed_by_partner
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
        "field_id" => "59-2", // living_expenses_payed_by_partner
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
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
                "relationship" => "application",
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
        'validator' => 'RelatedRequired',
        'data' => [
            "related" => [
                "relationship" => "expense",
                "min" => 1,
                "max" => 1
            ]
        ]
    ]
  
);
