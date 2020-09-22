<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

$resource = "expenses";

return array(
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'mortgage_owner_occupied_asset_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => [
                "kinds" => [ "11-6", "11-7" ]
            ],
            "related" => [
                "relationship" => "assets",
                "min" => 1,
                "max" => 1,
                "kinds" => [ "10-16" ]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'mortgage_line_credit_secured_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-6"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-19","13-21"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'credit_card_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-11"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-3"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'fuel_card_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-12"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-4"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'line_credit_unsecured_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-13"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-5"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'overdraft_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-14"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-6"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'store_card_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-15"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-7"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'dummy',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-18","11-20"]],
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
        'name' => 'car_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-18"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-9"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'novated_lease_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-20"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-10"]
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
            "validatable" => ["kinds" => ["11-21"]],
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
        'name' => 'other_asset_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-21"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-11"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'interest_free_finance_interest_free_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-23"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-13"]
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
            "validatable" => ["kinds" => ["11-24", "11-29"]],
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
        'name' => 'loan_as_guarantor_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-24"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-14"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'other_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-25"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-15"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'pay_day_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-26"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-16"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'unsecured_personal_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-27"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-17"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'line_credit_secured_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-29"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-19"]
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
          "validatable" => ["kinds" => ["11-30"]],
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
        'name' => 'mortgage_investment_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
          "validatable" => ["kinds" => ["11-30"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-20"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'hecs_help_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-32"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-23"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'other_expense_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-33"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-24"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'outstanding_taxation_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["11-34"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["13-25"]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'lead_expense_type',
        'strict' => '0',
        'level' => 'field',
        'name' => 'lead_expense_type_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "11-3",  "11-4",  "11-5",  "11-6",  "11-7",  "11-8",  "11-9",
                "11-11", "11-12", "11-13", "11-14", "11-15", "11-16", "11-18",
                "11-20", "11-21", "11-23", "11-24", "11-25", "11-26", "11-27",
                "11-29", "11-30", "11-32", "11-33", "11-34"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'expense_group',
        'strict' => '0',
        'level' => 'field',
        'name' => 'expense_group_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "11-3",  "11-4",  "11-5",  "11-6",  "11-7",  "11-8",  "11-9",
                "11-11", "11-12", "11-13", "11-14", "11-15", "11-16", "11-18",
                "11-20", "11-21", "11-23", "11-24", "11-25", "11-26", "11-27",
                "11-29", "11-30", "11-32", "11-33", "11-34"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'payment_amount',
        'strict' => '0',
        'level' => 'field',
        'name' => 'payment_amount_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "11-3",  "11-4",  "11-5",  "11-6",  "11-7",  "11-8",  "11-9",
                "11-11", "11-12", "11-13", "11-14", "11-15", "11-18",
                "11-20", "11-21", "11-23", "11-24", "11-25", "11-26", "11-27",
                "11-29", "11-30", "11-32", "11-33", "11-34"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'payment_frequency',
        'strict' => '0',
        'level' => 'field',
        'name' => 'payment_frequency_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "11-3",  "11-4",  "11-5",  "11-6",  "11-7",  "11-8",  "11-9",
                "11-11", "11-12", "11-13", "11-14", "11-15", "11-18",
                "11-20", "11-21", "11-23", "11-24", "11-25", "11-26", "11-27",
                "11-29", "11-30", "11-32", "11-33", "11-34"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'financial_institution',
        'strict' => '0',
        'level' => 'field',
        'name' => 'financial_institution_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "11-6",  "11-11", "11-12", "11-13", "11-14", "11-15",
                "11-18", "11-20", "11-21", "11-23", "11-24", "11-25",
                "11-26", "11-27", "11-29", "11-30"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'other_institution',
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
                        "value" => [
                            "11-6",  "11-11", "11-12", "11-13", "11-14", "11-15",
                            "11-16", "11-18", "11-20", "11-21", "11-23", "11-24",
                            "11-25", "11-26", "11-27", "11-29", "11-30"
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
            "error" => "Expense of this kind require the 'other_institution' field to be populated if 'number_of_dependants' is set to 'Other Institution'. " .
                        "Otherwise, 'other_institution' must be left blank."
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'to_be_paid_out',
        'strict' => '0',
        'level' => 'field',
        'name' => 'to_be_paid_out_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "11-11", "11-12", "11-13", "11-14", "11-15", "11-18",
                "11-20", "11-21", "11-23", "11-24", "11-25", "11-26",
                "11-27", "11-29", "11-30", "11-32", "11-33", "11-34"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'living_food_and_clothing',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_food_and_clothing_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => [ "11-16" ]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_transport',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_transport_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => [ "11-16" ]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_utilities_and_rates',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_utilities_and_rates_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => [ "11-16" ]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_lifestyle',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_lifestyle_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => [ "11-16" ]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_tv_and_communications',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_tv_and_communications_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => [ "11-16" ]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_child_care_fees',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_child_care_fees_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => [ "11-16" ]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_family_maintenance',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_family_maintenance_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => [ "11-16" ]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_insurance',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_insurance_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => [ "11-16" ]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_education',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_education_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => [ "11-16" ]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_other_living_expenses',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_other_living_expenses_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => [ "11-16" ]]
    ]
);
