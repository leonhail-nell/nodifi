<?php

$resource = 'kinds';

return array(
    [
        "id" => "1",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "15-2", // name"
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
        "field_id" => "15-2", // name"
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
        "field_id" => "15-2", // name"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
);