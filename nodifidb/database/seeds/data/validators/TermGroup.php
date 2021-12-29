<?php

$resource = 'term-groups';

return array(
    [
        "id" => "1",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "57-1",
        "validator" => "Laravel",
        "data" => [
            "rule" => "required",
        ],
    ],
    [
        "id" => "2",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "57-1",
        'validator' => 'CommonStrictRules',
        "data" => [
            'validation' => 'uniqueSlug',
        ],
    ],
    [
        "id" => "3",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "57-1",
        "validator" => "Laravel",
        "data" => [
            "rule" => "string",
        ],
    ],
    [
        "id" => "4",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "57-2",
        "validator" => "Laravel",
        "data" => [
            "rule" => "string",
        ],
    ]
);