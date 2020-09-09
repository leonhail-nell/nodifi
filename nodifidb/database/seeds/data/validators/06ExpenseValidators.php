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
            "validatable" => ["kinds" => ["59", "60"]],
            "related" => [
                "relationship" => "assets",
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
        'name' => 'mortgage_line_credit_secured_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["59"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["135","137"]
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
            "validatable" => ["kinds" => ["64"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["119"]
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
            "validatable" => ["kinds" => ["65"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["120"]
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
            "validatable" => ["kinds" => ["66"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["121"]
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
            "validatable" => ["kinds" => ["67"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["122"]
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
            "validatable" => ["kinds" => ["68"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["123"]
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
            "validatable" => ["kinds" => ["71","73"]],
            "related" => [
                "relationship" => "assets",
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
        'name' => 'car_loan_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["71"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["125"]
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
            "validatable" => ["kinds" => ["73"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["126"]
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
            "validatable" => ["kinds" => ["74"]],
            "related" => [
                "relationship" => "assets",
                "min" => 1,
                "max" => 1,
                "kinds" => [
                    "18", "19", "20", "21", "22",
                    "23", "24", "25", "26", "28",
                    "29", "35", "36", "37", "39",
                    "40", "41", "42", "43", "44",
                    "45", "46", "47", "48", "49"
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
            "validatable" => ["kinds" => ["74"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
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
        'name' => 'interest_free_finance_interest_free_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["76"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["129"]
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
            "validatable" => ["kinds" => ["77", "82"]],
            "related" => [
                "relationship" => "assets",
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
        'name' => 'loan_as_guarantor_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["77"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["130"]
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
            "validatable" => ["kinds" => ["78"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["131"]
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
            "validatable" => ["kinds" => ["79"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["132"]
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
            "validatable" => ["kinds" => ["80"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["133"]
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
            "validatable" => ["kinds" => ["82"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["135"]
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
            "validatable" => ["kinds" => ["83"]],
            "related" => [
                "relationship" => "assets",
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
        'name' => 'mortgage_investment_liabilities_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["83"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["136"]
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
            "validatable" => ["kinds" => ["85"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["139"]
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
            "validatable" => ["kinds" => ["86"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["140"]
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
            "validatable" => ["kinds" => ["87"]],
            "related" => [
                "relationship" => "liabilities",
                "min" => 1,
                "max" => 1,
                "kinds" => ["141"]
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
                "56","57","58","59","60","61","62",
                "64","65","66","67","68","69","71",
                "73","74","76","77","78","79","80",
                "82","83","85","86","87"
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
                "56","57","58","59","60","61","62",
                "64","65","66","67","68","69","71",
                "73","74","76","77","78","79","80",
                "82","83","85","86","87"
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
                "56","57","58","59","60","61","62",
                "64","65","66","67","68","69","71",
                "73","74","76","77","78","79","80",
                "82","83","85","86","87"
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
                "56","57","58","59","60","61","62",
                "64","65","66","67","68","69","71",
                "73","74","76","77","78","79","80",
                "82","83","85","86","87"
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
                "59","64","65","66","67","68",
                "69","71","73","74","76","77",
                "78","79","80","82","83"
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
                        "value" => ["59","64","65","66","67","68","69","71","73","74","76","77","78","79","80","82","83"],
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
                "operator" => "validator"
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
                "64","65","66","67","68","69","71",
                "73","74","76","77","78","79","80",
                "82","83","85","86","87"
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
        'data' => ["kinds" => ["69"]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_transport',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_transport_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["69"]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_utilities_and_rates',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_utilities_and_rates_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["69"]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_lifestyle',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_lifestyle_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["69"]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_tv_and_communications',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_tv_and_communications_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["69"]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_child_care_fees',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_child_care_fees_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["69"]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_family_maintenance',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_family_maintenance_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["69"]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_insurance',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_insurance_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["69"]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_education',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_education_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["69"]]
    ],
    [
        'resource' => $resource,
        'field' => 'living_other_living_expenses',
        'strict' => '0',
        'level' => 'field',
        'name' => 'living_other_living_expenses_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["69"]]
    ]
);
