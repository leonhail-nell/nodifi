<?php

$resource = 'addresses';

return array(
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // condition
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', [
                'New',
                'Demo',
                'Used',
            ])
        ]
    ],
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // registration_state
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', [
                'Australian Capital Territory',
                'New South Wales',
                'Northern Territory',
                'Queensland',
                'South Australia',
                'Tasmania',
                'Victoria',
                'Western Australia',
                'Outside Australia',
            ])
        ]
    ],
);
