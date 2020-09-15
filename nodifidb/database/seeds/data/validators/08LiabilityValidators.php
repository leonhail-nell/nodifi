<?php

$resource = "liabilities";

return array(
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'credit_card_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["119"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["64"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'fuel_card_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["120"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["65"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'line_credit_unsecured_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["121"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["66"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'overdraft_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["122"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["67"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'store_card_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["123"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["68"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'pumpkin',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["125", "126"]],
            "related" => [
                "resource" => "assets",
                "min" => 1,
                "max" => 1,
                "kinds" => ["33"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'apple',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["126"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["71"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'other_asset_loan_equipment_assets_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["127"]],
            "related" => [
                "resource" => "assets",
                "min" => 1,
                "max" => 1,
                "kinds" => ["18", "19", "20", "21", "22", "23", "24", "25", "26","28", "29", "35", "36", "37", "39", "40", "41", "42", "43", "44", "45", "46", "47", "48", "49"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'other_asset_loan_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["127"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["74"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'interest_free_finance_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["129"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["76"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'loan_as_guarantor_investment_property_asset_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["130", "135"]],
            "related" => [
                "resource" => "assets",
                "min" => 1,
                "max" => 1,
                "kinds" => ["14", "16"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'loan_as_guarantor_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["130"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["77"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'other_loan_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["131"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["78"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'pay_day_loan_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["132"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["79"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'unsecured_personal_loan_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["133"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["80"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'line_credit_secured_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["135"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["82"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'mortgage_investment_investment_property_asset_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["136"]],
            "related" => [
                "resource" => "assets",
                "min" => 1,
                "max" => 1,
                "kinds" => ["14"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'mortgage_investment_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["136"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["83"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'mortgage_owner_occupied_asset_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["136"]],
            "related" => [
                "resource" => "assets",
                "min" => 1,
                "max" => 1,
                "kinds" => ["16"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'mortgage_owner_occupied_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["137"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["59"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'hecs_help_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["139"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["85"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'other_liability_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["140"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["86"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'oustanding_taxation_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["141"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["87"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'oustanding_taxation_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["141"]],
            "related" => [
                "resource" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["87"]
            ]
        ]
    ],
    [
        'field_id' => 180,
        'resource' => $resource, 
        'strict' => '0',
        'level' => 'field',
        'name' => 'amount_financed_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["125","126","127","129","130","131","132","133","135","136","137"]]
    ],
    [
        'field_id' => 181,
        'resource' => $resource, 
        'strict' => '0',
        'level' => 'field',
        'name' => 'amount_financed_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["119","120","121","122","123","125","126","127","129","130","131","132","133","135","136","137","139","140","141"]]
    ],
    [
        'field_id' => 182,
        'resource' => $resource, 
        'strict' => '0',
        'level' => 'field',
        'name' => 'credit_limit_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["119","120","121","122","123"]]
    ],
    [
        'field_id' => 183,
        'resource' => $resource, 
        'strict' => '0',
        'level' => 'field',
        'name' => 'description_other_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["127","131","140"]]
    ],
    [
        'field_id' => 184,
        'resource' => $resource, 
        'strict' => '0',
        'level' => 'field',
        'name' => 'end_date_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["125","126","127","129","130","131","132","133","135","136","137","139","140","141"]]
    ],
    [
        'field_id' => 185,
        'resource' => $resource, 
        'strict' => '0',
        'level' => 'field',
        'name' => 'financial_institution_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["119","120","121","122","123","125","126","127","129","130","131","132","133","135","136","137"]]
    ],
    [
        'field_id' => 186,
        'resource' => $resource, 
        'strict' => '0',
        'level' => 'field',
        'name' => 'interest_rate_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["125","126","127","129","130","131","132","133","135","136","137"]]
    ],
    [
        'field_id' => 187,
        'resource' => $resource, 
        'strict' => '0',
        'level' => 'field',
        'name' => 'liability_description_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["119","120","121","122","123","125","126","127","129","130","131","132","133","135","136","137","139","140","141"]]
    ],
    [
        'field_id' => 189,
        'resource' => $resource, 
        'strict' => '0',
        'level' => 'field',
        'name' => 'mortgage_structure_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["135","136","137"]]
    ],
    [
        'field_id' => 190,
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
                                                "value" => ["119","120","121","122","123","125","126","127","129","130","131","132","133","135","136","137"],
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
                    "error" => "Liability of this kind require the \'other_institution\' field to be populated if \'number_of_dependants\' is set to \'Other Institution\'. Otherwise, \'other_institution\' must be left blank."
                ] 
    ],
    [
        'field_id' => 191,
        'resource' => $resource, 
        'strict' => '0',
        'level' => 'field',
        'name' => 'to_be_paid_out_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["119","120","121","122","123","125","126","127","129","130","131","132","133","135","136","137","139","140","141"]]
    ]
);