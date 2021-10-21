<?php

$resource = 'aux-plenti-incomes';

return array(
    [
        "id" => "1",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "51-1", // 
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
        "field_id" => "51-1", // 
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "3",
        "resource" => $resource,
        'active' => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "51-1", 
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', config('values.lenders.plenti.industry'))
        ]
    ],
    [
        "id" => "4",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "51-2", // 
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "5",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "51-2", // 
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "6",
        "resource" => $resource,
        'active' => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "51-2",
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', config('values.lenders.plenti.occupation'))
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
                "relationship" => "application",
                "min" => 1,
                "max" => 1
            ]
        ]
    ],
    [
        "id" => "8",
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
    ],

    
  
);
