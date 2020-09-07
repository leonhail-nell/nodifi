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
        'value' => 'required',
        'field' => 'being_sold_traded', // field name will be converted to id in seeder
        'name' => 'being_sold_traded_required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "14", "16", "18", "19", "20", "21", "22", "26", "27", "28",
                "29", "33", "34", "35", "36", "37", "38", "39", "40", "41",
                "42", "43", "44", "45", "46", "47", "48", "49"
            ],
        ],
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'required',
        'field' => 'covered_by_insurance', // field name will be converted to id in seeder
        'name' => 'covered_by_insurance_required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "14", "16", "18", "19", "20", "21", "22", "23", "24", "25", "26", "27", "28",
                "29", "30", "31", "32", "33", "34", "35", "36", "37", "38", "39", "40", "41",
                "42", "43", "44", "45", "46", "47", "48", "49"
            ]
        ],
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'required',
        'field' => 'description_other', // field name will be converted to id in seeder
        'name' => 'description_other_required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["8", "9", "10", "11", "12", "26", "45"]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'required',
        'field' => 'financial_institution', // field name will be converted to id in seeder
        'name' => 'financial_institution_required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["3", "4", "5"]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'required',
        'field' => 'make', // field name will be converted to id in seeder
        'name' => 'make_required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "18", "19", "20", "21", "27", "28", "29",
                "33", "34", "35", "36", "37", "38", "39",
                "40", "41", "42", "43", "44", "45", "46",
                "47", "48", "49"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'required',
        'field' => 'model', // field name will be converted to id in seeder
        'name' => 'model_required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "18", "19", "20", "21", "27", "28", "29",
                "33", "34", "35", "36", "37", "38", "39",
                "40", "41", "42", "43", "44", "45", "46",
                "47", "48", "49"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'value' => 'required',
        'field' => 'year_of_manufacture', // field name will be converted to id in seeder
        'name' => 'year_required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "18", "19", "20", "21", "27", "28", "29",
                "33", "34", "35", "36", "37", "38", "39",
                "40", "41", "42", "43", "44", "45", "46",
                "47", "48", "49"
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
                    ["field" => "kind.id", "value" => ["3", "4", "5"], "operator" => "eq"],
                    ["field" => "financial_institution", "value" => "Other Institution", "operator" => "eq"]
                ]
            ],
            "else" => [
                "field" => "other_institution", "value" => "", "operator" => "empty"
            ],
            "then" => [
                "field" => "other_institution", "value" => "", "operator" => "required"
            ],
            "error" =>  "Assets of this kind require the 'other_institution' field to be populated if 'financial_institution' is set to 'Other Institution'." .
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
            "validatable" => ["kinds" => ["14","16"]],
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
                "kinds" =>  ["19", "20", "21", "22", "23", "24", "25", "26", "28", "29", "35", "36", "37", "39", "40", "41", "42", "43", "44", "45", "46", "47", "48", "49"],
            ],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["127"]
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
                "kinds" => [ "33"],
            ],
            "related" => [
                "relationship" => "liabilities",
                "min" => 0,
                "max" => 1,
                "kinds" => ["125", "126"]
            ]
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
            "validatable" => ["kinds" => ["14","16"]],
            "related" => [
                "relationship" => "address",
                "min" => 1,
                "max" => 1
            ]
        ]
    ],
    [
        'field_id' => 166,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'asset_description_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["3","4","5","6","8","9","10","11","12","14","16","19","20","21","22","23","24","25","26","28","29","30","31","33","35","36","37","39","40","41","42","43","44","45","46","47","48","49"]]
    ],
    [
        'field_id' => 167,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'asset_value_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["3","4","5","6","8","9","10","11","12","14","16","19","20","21","22","23","24","25","26","28","29","30","31","33","35","36","37","39","40","41","42","43","44","45","46","47","48","49"]]
    ],
    [
        'field_id' => 172,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'being_sold_traded_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["14","16","19","20","21","22","26","28","29","33","35","36","37","39","40","41","42","43","44","45","46","47","48","49"]]
    ],
    [
        'field_id' => 173,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'covered_by_insurance_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["14","16","19","20","21","22","23","24","25","26","28","29","30","31","33","35","36","37","39","40","41","42","43","44","45","46","47","48","49"]]
    ],
    [
        'field_id' => 174,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'description_other_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["8","9","10","11","12","26","45"]]
    ],
    [
        'field_id' => 175,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'financial_institution_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["3","4","5"]]
    ],
    [
        'field_id' => 176,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'make_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["19","20","21","28","29","33","35","36","37","39","40","41","42","43","44","45","46","47","48","49"]]
    ],
    [
        'field_id' => 177,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'model_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["19","20","21","28","29","33","35","36","37","39","40","41","42","43","44","45","46","47","48","49"]]
    ],
    [
        'field_id' => 178,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'other_institution_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
                    "if" => [
                                "function" => "and",
                                "conditions" =>  [
                                            [
                                                "field" => "kind.id",
                                                "value" => ["3","4","5"],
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
                    "error" => "Asset of this kind require the \'other_institution\' field to be populated if \'financial_institution\' is set to \'Other Institution\'. Otherwise, \'other_institution\' must be left blank."
                ]
    ],
    [
        'field_id' => 179,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'year_of_manufacture_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["19","20","21","28","29","33","35","36","37","39","40","41","42","43","44","45","46","47","48","49"]]
    ]
);