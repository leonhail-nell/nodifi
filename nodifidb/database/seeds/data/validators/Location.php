<?php

$resource = 'locations';

return array(
    [
        "id" => "1",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "16-1", // name"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "2",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "16-1", // name"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "3",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "16-1", // name"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "4",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "16-2", // postcode"
        "validator" => "Laravel",
        "data" => [
            "rule" => "integer"
        ]
    ],
    [
        "id" => "5",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "16-2", // postcode"
        "validator" => "Laravel",
        "data" => [
            "rule" => "digits_between:4,5"
        ]
    ],
    [
        "id" => "6",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "16-3", // locality"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "7",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "16-3", // locality"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "8",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "16-4", // state_abr"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "9",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "16-4", // state_abr"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "10",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "16-5", // country"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "11",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "16-5", // country"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
);