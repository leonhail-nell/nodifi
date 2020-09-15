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
                "resource" => "parts",
                "relationship" => "child",
                "min" => 1,
                "max" => null,
                "kinds" => ["216"]
            ]
        ]
    ],
    [
        'field_id' => 46,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'business_legal_name_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["51", "52", "53"]]
    ],
    [
        'field_id' => 47,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'abn_number_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["52", "53"]]
    ],
    [
        'field_id' => 51,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'nature_of_business_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["51", "52", "53"]]
    ],
    [
        'field_id' => 52,
        'resource' => $resource,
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
                    "error" => "Business of this kind require the \'date_registered_abn\' field to be populated if \'abn_number\' is set to \'null\'. Otherwise, \'date_registered_abn\' must be left blank."
                ] 
    ],
    [
        'field_id' => 53,
        'resource' => $resource,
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
                    "error" => "Business of this kind require the \'date_registered_gst\' field to be populated if \'gst_registered \' is set to \'null\'. Otherwise, \'date_registered_gst\' must be left blank."
                ] 
    ]
);