<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

$resource = 'businesses';

return array(
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'partnership_child_parts_partner_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["52"]],
            "related" => [
                "relationship" => "childParts",
                "min" => 1,
                "max" => null,
                "kinds" => ["216"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'business_legal_name',
        'strict' => '0',
        'level' => 'field',
        'name' => 'business_legal_name_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["51", "52", "53"]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'abn_number',
        'strict' => '0',
        'level' => 'field',
        'name' => 'abn_number_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["52", "53"]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'nature_of_business',
        'strict' => '0',
        'level' => 'field',
        'name' => 'nature_of_business_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["51", "52", "53"]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'date_registered_abn',
        'strict' => '0',
        'level' => 'field',
        'name' => 'date_registered_abn_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => ["51"],
                        "operator" => "eq"
                    ],
                    [
                        "field" => "abn_number",
                        "value" => "0",
                        "operator" => "neq"
                    ]
                ]
            ],
            "else" => [
                "field" => "date_registered_abn",
                "value" => "",
                "operator" => "empty"
            ],
            "then" => [
                "field" => "date_registered_abn",
                "value" => "",
                "operator" => "required"
            ],
            "error" => "Business of this kind require the 'date_registered_abn' field to be populated if 'abn_number' is set to 'null'. ".
                        "Otherwise, 'date_registered_abn' must be left blank."
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'date_registered_gst',
        'strict' => '0',
        'level' => 'field',
        'name' => 'date_registered_gst_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => ["51","52","53"],
                        "operator" => "eq"
                    ],
                    [
                        "field" => "gst_registered",
                        "value" => "1",
                        "operator" => "eq"
                    ]
                ]
            ],
            "else" => [
                "field" => "date_registered_gst",
                "value" => "",
                "operator" => "empty"
            ],
            "then" => [
                "field" => "date_registered_gst",
                "value" => "",
                "operator" => "required"
            ],
            "error" => "Business of this kind require the 'date_registered_gst' field to be populated if 'gst_registered ' is set to 'null'. " .
                        "Otherwise, 'date_registered_gst' must be left blank."
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'acn_number',
        'strict' => '0',
        'level' => 'field',
        'name' => 'acn_number_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["51"]
        ]
    ]

);