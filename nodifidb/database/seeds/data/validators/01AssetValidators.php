<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

$resource = 'assets';

return array(
    [
        "id" => "1",
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        "field_id" => "10-7", // 'being_sold_traded'
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "10-14","10-16","10-19","10-20","10-21","10-22","10-26","10-28","10-29",
                "10-33","10-35","10-36","10-37","10-39","10-40","10-41","10-42","10-43",
                "10-44","10-45","10-46","10-47","10-48","10-49"
            ],
        ],
    ],
    [
        "id" => "2",
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        "field_id" => "10-8", // 'covered_by_insurance'
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "10-14","10-16","10-19","10-20","10-21","10-22",
                "10-23","10-24","10-25","10-26","10-28","10-29",
                "10-30","10-31","10-33","10-35","10-36","10-37",
                "10-39","10-40","10-41","10-42","10-43","10-44",
                "10-45","10-46","10-47","10-48","10-49"
            ]
        ],
    ],
    [
        "id" => "3",
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        "field_id" => "10-9", // 'description_other'
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "10-8", "10-9", "10-10", "10-11", "10-12", "10-26", "10-45"
            ]
        ]
    ],
    [
        "id" => "4",
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        "field_id" => "10-10", // 'financial_institution'
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["10-3", "10-4", "10-5"]
        ]
    ],
    [
        "id" => "5",
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        "field_id" => "10-11", // 'make'
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "10-19", "10-20", "10-21", "10-28", "10-29",
                "10-33", "10-35", "10-36", "10-37", "10-39",
                "10-40", "10-41", "10-42", "10-43", "10-44",
                "10-45", "10-46", "10-47", "10-48", "10-49"
            ]
        ]
    ],
    [
        "id" => "6",
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        "field_id" => "10-12", // 'model'
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "10-19", "10-20", "10-21", "10-28", "10-29",
                "10-33", "10-35", "10-36", "10-37", "10-39",
                "10-40", "10-41", "10-42", "10-43", "10-44",
                "10-45", "10-46", "10-47", "10-48", "10-49"
            ]
        ]
    ],
    [
        "id" => "7",
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        "field_id" => "10-14", // 'year_of_manufacture'
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "10-19", "10-20", "10-21", "10-28", "10-29",
                "10-33", "10-35", "10-36", "10-37", "10-39",
                "10-40", "10-41", "10-42", "10-43", "10-44",
                "10-45", "10-46", "10-47", "10-48", "10-49"
            ]
        ]
    ],
    [
        "id" => "8",
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        "field_id" => "10-13", // 'other_institution'
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" => [
                    [
                        "field" => "kind.id",
                        "value" => [ "10-3", "10-4", "10-5" ],
                        "operator" => "eq"
                    ],
                    [
                        "field" => "financial_institution",
                        "value" => "Other Institution",
                        "operator" => "eq"
                    ]
                ]
            ],
            "else" => [
                "field" => "other_institution",
                "value" => "",
                "operator" => "empty"
            ],
            "then" => [
                "field" => "other_institution",
                "value" => "",
                "operator" => "required"
            ],
            "error" =>  "Assets of this kind require the 'other_institution' field to be populated if 'financial_institution' is set to 'Other Institution'. " .
                        "Otherwise, 'other_institution' must be left blank."
        ]
    ],
    [
        "id" => "9",
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedRequiredByKinds',
        'data' => [
            "validatable" => [
                "kinds" => [ "10-14", "10-16" ]
            ],
            "related" => [
                "relationship" => "address",
                "min" => 1,
                "max" => 1
            ]
        ]
    ],
    [
        "id" => "10",
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => [
                "kinds" =>  [
                    "10-19", "10-20", "10-21", "10-22", "10-23",
                    "10-24", "10-25", "10-26", "10-28", "10-29",
                    "10-35", "10-36", "10-37", "10-39", "10-40",
                    "10-41", "10-42", "10-43", "10-44", "10-45",
                    "10-46", "10-47", "10-48", "10-49"
                ],
            ],
            "related" => [
                "relationship" => "liabilities",
                "min" => null,
                "max" => 1,
                "kinds" => [ "13-11" ]
            ]
        ]
    ],
    [
        "id" => "11",
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => [
                "kinds" => [ "10-33" ],
            ],
            "related" => [
                "relationship" => "liabilities",
                "min" => null,
                "max" => 1,
                "kinds" => [ "13-9", "13-10" ]
            ]
        ]
    ],
    [
        "id" => "12",
        'resource' => $resource,
        "field_id" => "10-1", // 'asset_description
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "10-3",  "10-4",  "10-5",  "10-6",  "10-8",  "10-9",  "10-10",
                "10-11", "10-12", "10-14", "10-16", "10-19", "10-20", "10-21",
                "10-22", "10-23", "10-24", "10-25", "10-26", "10-28", "10-29",
                "10-30", "10-31", "10-33", "10-35", "10-36", "10-37", "10-39",
                "10-40", "10-41", "10-42", "10-43", "10-44", "10-45", "10-46",
                "10-47", "10-48", "10-49"
            ]
        ]
    ],
    [
        "id" => "13",
        'resource' => $resource,
        "field_id" => "10-2", // 'asset_value
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "10-3",  "10-4",  "10-5",  "10-6",  "10-8",  "10-9",  "10-10",
                "10-11", "10-12", "10-14", "10-16", "10-19", "10-20", "10-21",
                "10-22", "10-23", "10-24", "10-25", "10-26", "10-28", "10-29",
                "10-30", "10-31", "10-33", "10-35", "10-36", "10-37", "10-39",
                "10-40", "10-41", "10-42", "10-43", "10-44", "10-45", "10-46",
                "10-47", "10-48","10-49"
            ]
        ]
    ]
);