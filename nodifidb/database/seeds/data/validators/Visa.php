<?php

$resource = 'visas';

return array(
    [
        "id" => "1",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "17-1", // subclass"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "2",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "17-1", // subclass"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:80"
        ]
    ],
    [
        "id" => "3",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "17-2", // name"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "4",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "17-2", // name"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "5",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "17-3", // home_affairs_url"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "6",
        "resource" => "$resource",
        "strict" => "1",
        "level" => "field",
        "field_id" => "17-3", // home_affairs_url"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
);