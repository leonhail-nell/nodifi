<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

$resource = "purchases";

return array(
    [
        'resource' => $resource,
        'field' => 'purchase_price',
        'strict' => '0',
        'level' => 'field',
        'name' => 'purchase_price_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "156","158","159","160","161","162",
                "163","164","165","166","167","168",
                "170","171","172","173","174","176",
                "178","182","183","184","186","187"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'trade_in_description',
        'strict' => '0',
        'level' => 'field',
        'name' => 'trade_in_description_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => [
                            "156","158","159","160","161","162",
                            "163","164","165","166","167","168",
                            "170","171","172","173","174","176",
                            "178","182","183","184","186","187"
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
        'resource' => $resource,
        'field' => 'payout_to',
        'strict' => '0',
        'level' => 'field',
        'name' => 'payout_to_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => [
                            "156","158","159","160","161","162",
                            "163","164","165","166","167","168",
                            "170","171","172","173","174","176",
                            "178","182","183","184","186","187"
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
        'resource' => $resource,
        'field' => 'condition',
        'strict' => '0',
        'level' => 'field',
        'name' => 'condition_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "156","158","159","160","161","162",
                "163","164","165","166","167","168",
                "170","171","172","173","174","176",
                "178","182","183","184","186","187"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'year_of_manufacture',
        'strict' => '0',
        'level' => 'field',
        'name' => 'year_of_manufacture_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "156","158","159","160","161","162",
                "163","164","165","166","167","168",
                "170","171","172","173","174","176",
                "178","182","183","184","186","187"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'make',
        'strict' => '0',
        'level' => 'field',
        'name' => 'make_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "156","158","159","160","161","162",
                "163","164","165","166","167","168",
                "170","171","172","173","174","176",
                "178","182","183","184","186","187"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'model',
        'strict' => '0',
        'level' => 'field',
        'name' => 'model_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "156","158","159","160","161","162",
                "163","164","165","166","167","168",
                "170","171","172","173","174","176",
                "178","182","183","184","186","187"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'description',
        'strict' => '0',
        'level' => 'field',
        'name' => 'description_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["185"]
        ]
    ],
);