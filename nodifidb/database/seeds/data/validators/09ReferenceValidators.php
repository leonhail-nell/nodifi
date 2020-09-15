<?php

$resource = "references";

return array(
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'coconut',
        'validator' => 'RelatedRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["151","152","153","154"]],
            "related" => [
                "resource" => "address",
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
        'name' => 'accountant_personal_person_required',
        'validator' => 'RelatedRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["151","154"]],
            "related" => [
                "resource" => "person",
                "min" => 1,
                "max" => 1
            ]
        ]
    ],
    
    [
        'field_id' => 62,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'is_business_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["151", "152", "153"]]
    ],
    
    [
        'field_id' => 63,
        'resource' => $resource, 
        'strict' => '0',
        'level' => 'field',
        'name' => 'phone_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["151", "152", "153", "154"]]
    ],
    [
        'field_id' => 60,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'business_name_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
                    "if" => [
                                "function" => "and", 
                                "conditions" =>  [ 
                                            [
                                                "field" => "kind.id",
                                                "value" => ["151","152","153"],
                                                "operator" => "eq"
                                            ], 
                                            [
                                                "field" => "is_business", 
                                                "value" => "1", 
                                                "operator" => "eq"
                                            ]
                                        ]
                            ], 
                    "else" => [
                                "field" => "business_name",
                                "value" => "",
                                "operator" => "empty"
                            ],
                    "then" => [
                                "field" => "business_name",
                                "value" => "",
                                "operator" => "required"
                            ], 
                    "error" => "Reference of this kind require the \'business_name\' field to be populated if \'is_business \' is set to \'null\'. Otherwise, \'business_name\' must be left blank."
                ] 
    ],
    [
        'field_id' => 64,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'date_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
                    "if" => [
                                "function" => "and", 
                                "conditions" =>  [ 
                                            [
                                                "field" => "kind.id",
                                                "value" => ["151","152","153","154"],
                                                "operator" => "eq"
                                            ], 
                                            [
                                                "field" => "date", 
                                                "value" => "date('Y-m-d')", 
                                                "operator" => "eq"
                                            ]
                                        ]
                            ], 
                    "else" => [
                                "field" => "date",
                                "value" => "",
                                "operator" => "empty"
                            ],
                    "then" => [
                                "field" => "date",
                                "value" => "",
                                "operator" => "required"
                            ], 
                    "error" => "Reference of this kind require the \'date\' field to be populated if \'date \' is set to today. Otherwise, \'date\' must be left blank."
                ] 
    ],
    [
        'field_id' => 65,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'relationship_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
                    "if" => [
                                "function" => "and", 
                                "conditions" =>  [ 
                                            [
                                                "field" => "kind.id",
                                                "value" => ["151"],
                                                "operator" => "eq"
                                            ], 
                                            [
                                                "field" => "relationship", 
                                                "value" => "Accountant", 
                                                "operator" => "eq"
                                            ]
                                        ]
                            ], 
                    "else" => [
                                "field" => "relationship",
                                "value" => "",
                                "operator" => "empty"
                            ],
                    "then" => [
                                "field" => "relationship",
                                "value" => "",
                                "operator" => "required"
                            ], 
                    "error" => "Reference of this kind require the \'relationship\' field to be populated if \'relationship \' is set to Accountant. Otherwise, \'relationship\' must be left blank."
                ] 
    ],
    [
        'field_id' => 65,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'relationship_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
                    "if" => [
                                "function" => "and", 
                                "conditions" =>  [ 
                                            [
                                                "field" => "kind.id",
                                                "value" => ["152"],
                                                "operator" => "eq"
                                            ], 
                                            [
                                                "field" => "relationship", 
                                                "value" => "Business", 
                                                "operator" => "eq"
                                            ]
                                        ]
                            ], 
                    "else" => [
                                "field" => "relationship",
                                "value" => "",
                                "operator" => "empty"
                            ],
                    "then" => [
                                "field" => "relationship",
                                "value" => "",
                                "operator" => "required"
                            ], 
                    "error" => "Reference of this kind require the \'relationship\' field to be populated if \'relationship \' is set to Business. Otherwise, \'relationship\' must be left blank."
                ] 
    ]
);