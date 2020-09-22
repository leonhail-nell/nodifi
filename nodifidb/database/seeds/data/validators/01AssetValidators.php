<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

$resource = 'assets';

return array(
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'validator',
        'field' => 'being_sold_traded', // field name will be converted to id in seeder
        'name' => 'being_sold_traded_required',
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
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'validator',
        'field' => 'covered_by_insurance', // field name will be converted to id in seeder
        'name' => 'covered_by_insurance_required',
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
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'validator',
        'field' => 'description_other', // field name will be converted to id in seeder
        'name' => 'description_other_required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "10-8", "10-9", "10-10", "10-11", "10-12", "10-26", "10-45"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'validator',
        'field' => 'financial_institution', // field name will be converted to id in seeder
        'name' => 'financial_institution_required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["10-3", "10-4", "10-5"]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'validator',
        'field' => 'make', // field name will be converted to id in seeder
        'name' => 'make_required',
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
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'validator',
        'field' => 'model', // field name will be converted to id in seeder
        'name' => 'model_required',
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
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'validator',
        'field' => 'year_of_manufacture', // field name will be converted to id in seeder
        'name' => 'year_of_manufacture_required',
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
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'validator',
        'field' => 'other_institution', // field name will be converted to id in seeder
        'name' => 'other_institution_conditionally_required',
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
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'property_address_required',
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
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'carrot',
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
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'motor_vehicle_required',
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
        'resource' => $resource,
        'field' => 'asset_description',
        'strict' => '0',
        'level' => 'field',
        'name' => 'asset_description_required',
        'value' => 'validator',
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
        'resource' => $resource,
        'field' => 'asset_value',
        'strict' => '0',
        'level' => 'field',
        'name' => 'asset_value_required',
        'value' => 'validator',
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
    ],
);