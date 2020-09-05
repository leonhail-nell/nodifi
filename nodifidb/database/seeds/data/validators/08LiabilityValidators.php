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
                "relationship" => "expenses",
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
                "relationship" => "expenses",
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
                "relationship" => "expenses",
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
                "relationship" => "expenses",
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
                "relationship" => "expenses",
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
        'name' => 'store_card_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["125", "126"]],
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
        'name' => 'car_loan_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["125"]],
            "related" => [
                "relationship" => "expenses",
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
        'name' => 'novated_lease_car_loan_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["126"]],
            "related" => [
                "relationship" => "expenses",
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
                "relationship" => "assets",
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
        'name' => 'interest_free_finance_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["129"]],
            "related" => [
                "relationship" => "expenses",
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
        'name' => 'loan_as_guarantor_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["130"]],
            "related" => [
                "relationship" => "expenses",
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
                "relationship" => "expenses",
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
                "relationship" => "expenses",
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
                "relationship" => "expenses",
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
                "relationship" => "expenses",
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
        'name' => 'mortgage_investment_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["136"]],
            "related" => [
                "relationship" => "expenses",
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
        'name' => 'mortgage_owner_occupied_expenses_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["137"]],
            "related" => [
                "relationship" => "expenses",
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
                "relationship" => "expenses",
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
                "relationship" => "expenses",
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
                "relationship" => "expenses",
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
                "relationship" => "expenses",
                "min" => 1,
                "max" => 1,
                "kinds" => ["87"]
            ]
        ]
    ]
);