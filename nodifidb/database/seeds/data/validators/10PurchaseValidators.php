<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

$resource = "purchases";

return array(
    [
        "id" => "1",
        'resource' => $resource,
        "field_id" => "9-1", // 'purchase_price',
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "9-2",  "9-4",  "9-5",  "9-6",  "9-7",  "9-8",
                "9-9",  "9-10", "9-11", "9-12", "9-13", "9-14",
                "9-16", "9-17", "9-18", "9-19", "9-20", "9-22",
                "9-24", "9-28", "9-29", "9-30", "9-32", "9-33"
            ]
        ]
    ],
    [
        "id" => "2",
        'resource' => $resource,
        "field_id" => "9-4", // 'trade_in_description',
        'strict' => '0',
        'level' => 'field',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => [
                            "9-2",  "9-4",  "9-5",  "9-6",  "9-7",  "9-8",
                            "9-9",  "9-10", "9-11", "9-12", "9-13", "9-14",
                            "9-16", "9-17", "9-18", "9-19", "9-20", "9-22",
                            "9-24", "9-28", "9-29", "9-30", "9-32", "9-33"
                        ],
                        "operator" => "eq"
                    ],
                    [
                        "field" => "trade_in_amount",
                        "value" => "0",
                        "operator" => "gt"
                    ]
                ]
            ],
            "else" => [
                "field" => "trade_in_description",
                "value" => "",
                "operator" => "empty"
            ],
            "then" => [
                "field" => "trade_in_description",
                "value" => "",
                "operator" => "required"
            ],
            "error" => "Purchase of this kind require the 'trade_in_description' field to be populated if 'trade_in_amount ' is greater than '0'. " .
                        "Otherwise, 'trade_in_description' must be left blank."
        ]
    ],
    [
        "id" => "3",
        'resource' => $resource,
        "field_id" => "9-6", // 'payout_to',
        'strict' => '0',
        'level' => 'field',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => [
                            "9-2",  "9-4",  "9-5",  "9-6",  "9-7",  "9-8",
                            "9-9",  "9-10", "9-11", "9-12", "9-13", "9-14",
                            "9-16", "9-17", "9-18", "9-19", "9-20", "9-22",
                            "9-24", "9-28", "9-29", "9-30", "9-32", "9-33"
                        ],
                        "operator" => "eq"
                    ],
                    [
                        "field" => "payout_amount",
                        "value" => "0",
                        "operator" => "gt"
                    ]
                ]
            ],
            "else" => [
                "field" => "payout_to",
                "value" => "",
                "operator" => "empty"
            ],
            "then" => [
                "field" => "payout_to",
                "value" => "",
                "operator" => "required"
            ],
            "error" => "Reference of this kind require the 'payout_to' field to be populated if 'payout_amount ' is set to 'null'. " .
                        "Otherwise, 'payout_to' must be left blank."
        ]
    ],
    [
        "id" => "4",
        'resource' => $resource,
        "field_id" => "9-9", // 'condition',
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "9-2",  "9-4",  "9-5",  "9-6",  "9-7",  "9-8",
                "9-9",  "9-10", "9-11", "9-12", "9-13", "9-14",
                "9-16", "9-17", "9-18", "9-19", "9-20", "9-22",
                "9-24", "9-28", "9-29", "9-30", "9-32", "9-33"
            ]
        ]
    ],
    [
        "id" => "5",
        'resource' => $resource,
        "field_id" => "9-10", // 'year_of_manufacture',
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "9-2",  "9-4",  "9-5",  "9-6",  "9-7",  "9-8",
                "9-9",  "9-10", "9-11", "9-12", "9-13", "9-14",
                "9-16", "9-17", "9-18", "9-19", "9-20", "9-22",
                "9-24", "9-28", "9-29", "9-30", "9-32", "9-33"
            ]
        ]
    ],
    [
        "id" => "6",
        'resource' => $resource,
        "field_id" => "9-11", // 'make',
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "9-2",  "9-4",  "9-5",  "9-6",  "9-7",  "9-8",
                "9-9",  "9-10", "9-11", "9-12", "9-13", "9-14",
                "9-16", "9-17", "9-18", "9-19", "9-20", "9-22",
                "9-24", "9-28", "9-29", "9-30", "9-32", "9-33"
            ]
        ]
    ],
    [
        "id" => "7",
        'resource' => $resource,
        "field_id" => "9-12", // 'model',
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "9-2",  "9-4",  "9-5",  "9-6",  "9-7",  "9-8",
                "9-9",  "9-10", "9-11", "9-12", "9-13", "9-14",
                "9-16", "9-17", "9-18", "9-19", "9-20", "9-22",
                "9-24", "9-28", "9-29", "9-30", "9-32", "9-33"
            ]
        ]
    ],
    [
        "id" => "8",
        'resource' => $resource,
        "field_id" => "9-8", // 'description',
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["9-31"]
        ]
    ],
);