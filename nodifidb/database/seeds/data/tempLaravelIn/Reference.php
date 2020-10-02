<?php

$resource = 'references';

return array(
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // relationship
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', [
                'Friend',
                'Family Member',
                'Accountant',
                'Landlord - RE Agent',
                'Landlord - Private',
                'Trade',
                'Work Colleague',
            ])
        ]
    ],
);
