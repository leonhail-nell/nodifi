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
            "validatable" => [
                "kinds" => [ "13-3" ]
            ],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => [ "11-11" ]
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
            "validatable" => ["kinds" => ["13-4"]],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-12"]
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
            "validatable" => ["kinds" => ["13-5"]],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-13"]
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
            "validatable" => ["kinds" => ["13-6"]],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-14"]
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
            "validatable" => ["kinds" => ["13-7"]],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-15"]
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
            "validatable" => ["kinds" => ["13-9", "13-10"]],
            "related" => [
                "relationship" => "assets",
                "min" => 1,
                "max" => 1,
                "kinds" => ["10-33"]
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
            "validatable" => ["kinds" => ["13-10"]],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-18"]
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
            "validatable" => [
                "kinds" => ["13-11"]
            ],
            "related" => [
                "relationship" => "assets",
                "min" => 1,
                "max" => 1,
                "kinds" => [
                    "10-18", "10-19", "10-20", "10-21", "10-22",
                    "10-23", "10-24", "10-25", "10-26", "10-28",
                    "10-29", "10-35", "10-36", "10-37", "10-39",
                    "10-40", "10-41", "10-42", "10-43", "10-44",
                    "10-45", "10-46", "10-47", "10-48", "10-49"
                ]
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
            "validatable" => [
                "kinds" => ["13-11"]
            ],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-21"]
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
            "validatable" => [
                "kinds" => ["13-13"]
            ],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-23"]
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
            "validatable" => [
                "kinds" => ["13-14", "13-19"]
            ],
            "related" => [
                "relationship" => "assets",
                "min" => 1,
                "max" => 1,
                "kinds" => ["10-14", "10-16"]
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
            "validatable" => [
                "kinds" => ["13-14"]
            ],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-24"]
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
            "validatable" => [
                "kinds" => ["13-15"]
            ],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-25"]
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
            "validatable" => [
                "kinds" => ["13-16"]
            ],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-26"]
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
            "validatable" => [
                "kinds" => ["13-17"]
            ],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-27"]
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
            "validatable" => [
                "kinds" => ["13-19"]
            ],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-29"]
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
            "validatable" => [
                "kinds" => ["13-20"]
            ],
            "related" => [
                "relationship" => "assets",
                "min" => 1,
                "max" => 1,
                "kinds" => ["10-14"]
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
            "validatable" => [
                "kinds" => ["13-20"]
            ],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-30"]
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
            "validatable" => [
                "kinds" => ["13-20"]
            ],
            "related" => [
                "relationship" => "assets",
                "min" => 1,
                "max" => 1,
                "kinds" => ["10-16"]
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
            "validatable" => [
                "kinds" => ["13-21"]
            ],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-6"]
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
            "validatable" => [
                "kinds" => ["13-23"]
            ],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-32"]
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
            "validatable" => [
                "kinds" => ["13-24"]
            ],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-33"]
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
            "validatable" => [
                "kinds" => ["13-25"]
            ],
            "related" => [
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["11-34"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'field' => 'amount_financed',
        'name' => 'amount_financed_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "13-9",  "13-10", "13-11", "13-13", "13-14",
                "13-15", "13-16", "13-17", "13-19", "13-20",
                "13-21"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'field' => 'amount_owing',
        'name' => 'amount_owing_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "13-3",  "13-4",  "13-5",  "13-6",  "13-7",  "13-9",
                "13-10", "13-11", "13-13", "13-14", "13-15", "13-16",
                "13-17", "13-19", "13-20", "13-21", "13-23", "13-24",
                "13-25"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'field' => 'credit_limit',
        'name' => 'credit_limit_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "13-3", "13-4", "13-5", "13-6", "13-7"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'field' => 'description_other',
        'name' => 'description_other_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "13-11", "13-15", "13-24"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'field' => 'end_date',
        'name' => 'end_date_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "13-9",  "13-10", "13-11", "13-13", "13-14",
                "13-15", "13-16", "13-17", "13-19", "13-20",
                "13-21", "13-23", "13-24", "13-25"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'field' => 'financial_institution',
        'name' => 'financial_institution_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "13-3",  "13-4",  "13-5",  "13-6",  "13-7",  "13-9",
                "13-10", "13-11", "13-13", "13-14", "13-15", "13-16",
                "13-17", "13-19", "13-20", "13-21"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'field' => 'interest_rate',
        'name' => 'interest_rate_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "13-9",  "13-10", "13-11", "13-13", "13-14", "13-15",
                "13-16", "13-17", "13-19", "13-20", "13-21"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'field' => 'liability_description',
        'name' => 'liability_description_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "13-3",  "13-4",  "13-5",  "13-6",  "13-7",  "13-9",
                "13-10", "13-11", "13-13", "13-14", "13-15", "13-16",
                "13-17", "13-19", "13-20", "13-21", "13-23", "13-24",
                "13-25"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'field' => 'mortgage_structure',
        'name' => 'mortgage_structure_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["13-19", "13-20", "13-21"]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'field' => 'other_institution',
        'name' => 'other_institution_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => [
                            "13-3",  "13-4",  "13-5",  "13-6",  "13-7",  "13-9",
                            "13-10", "13-11", "13-13", "13-14", "13-15", "13-16",
                            "13-17", "13-19", "13-20", "13-21"
                        ],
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
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'field' => 'to_be_paid_out',
        'name' => 'to_be_paid_out_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "13-3",  "13-4",  "13-5",  "13-6",  "13-7",  "13-9",
                "13-10", "13-11", "13-13", "13-14", "13-15", "13-16",
                "13-17", "13-19", "13-20", "13-21", "13-23", "13-24",
                "13-25"
            ]
        ]
    ]
);