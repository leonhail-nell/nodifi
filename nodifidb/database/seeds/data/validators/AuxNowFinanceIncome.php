<?php

$resource = 'aux-now-finance-incomes';

return array(
    [
        "id" => "1",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "60-1", // partner_employed
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "2",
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
        "id" => "3",
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'record',
        'validator' => 'RelatedRequired',
        'data' => [
            "related" => [
                "relationship" => "income",
                "min" => 1,
                "max" => 1
            ]
        ]
    ]
  
);
