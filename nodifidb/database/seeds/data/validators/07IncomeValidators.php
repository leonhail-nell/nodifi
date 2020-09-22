<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

$resource = "incomes";

return array(
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'rental_income_investment_property_assets_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => [
                "kinds" => [ "12-21" ]
            ],
            "related" => [
                "relationship" => "assets",
                "min" => 1,
                "max" => 1,
                "kinds" => [ "10-14" ]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'superannuation_assets_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => [
                "kinds" => [ "12-21" ]
            ],
            "related" => [
                "relationship" => "assets",
                "min" => 1,
                "max" => 1,
                "kinds" => [ "10-14" ]
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'abn',
        'strict' => '0',
        'level' => 'field',
        'name' => 'abn_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "12-29" ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'additional_notes',
        'strict' => '0',
        'level' => 'field',
        'name' => 'additional_notes_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "12-23", "12-25", "12-26", "12-27" ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'benefit_amount',
        'strict' => '0',
        'level' => 'field',
        'name' => 'benefit_amount_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "12-3", "12-4",  "12-5",  "12-6",  "12-7",  "12-8",
                "12-9", "12-10", "12-11", "12-12", "12-13", "12-14"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'bonus_monthly_net',
        'strict' => '0',
        'level' => 'field',
        'name' => 'bonus_monthly_net_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => ["12-28"],
                        "operator" => "eq"
                    ],
                    [
                        "field" => "bonus_monthly_net",
                        "value" => "null",
                        "operator" => "neq"
                    ]
                ]
            ],
            "else" => [
                "field" => "bonus_monthly_net",
                "value" => "",
                "operator" => "empty"
            ],
            "then" => [
                "field" => "bonus_monthly_net",
                "value" => "",
                "operator" => "required"
            ],
            "error" => "Income of this kind require the \'bonus_monthly_net\' field to be populated if \'bonus_monthly_net \' is set to null. Otherwise, \'bonus_monthly_net\' must be left blank."
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'business_name',
        'strict' => '0',
        'level' => 'field',
        'name' => 'business_name_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "12-16", "12-29"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'commission_monthly_net',
        'strict' => '0',
        'level' => 'field',
        'name' => 'commission_monthly_net_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => [ "12-28" ],
                        "operator" => "eq"
                    ],
                    [
                        "field" => "commission_monthly_net",
                        "value" => "null",
                        "operator" => "neq"
                    ]
                ]
            ],
            "else" => [
                "field" => "commission_monthly_net",
                "value" => "",
                "operator" => "empty"
            ],
            "then" => [
                "field" => "commission_monthly_net",
                "value" => "",
                "operator" => "required"
            ],
            "error" => "Income of this kind require the \'commission_monthly_net\' field to be populated if \'commission_monthly_net \' is set to null. Otherwise, \'commission_monthly_net\' must be left blank."
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'contact_person_direct_mobile',
        'strict' => '0',
        'level' => 'field',
        'name' => 'contact_person_direct_mobile_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "12-28"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'employer_name',
        'strict' => '0',
        'level' => 'field',
        'name' => 'employer_name_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "12-28"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'employment_contact_person',
        'strict' => '0',
        'level' => 'field',
        'name' => 'employment_contact_person_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "12-28"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'employment_job_status',
        'strict' => '0',
        'level' => 'field',
        'name' => 'employment_job_status_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "12-28","12-29"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'employment_on_probation',
        'strict' => '0',
        'level' => 'field',
        'name' => 'employment_on_probation_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "12-28"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'income_period',
        'strict' => '0',
        'level' => 'field',
        'name' => 'income_period_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "12-3",  "12-4",  "12-5",  "12-6",  "12-7",  "12-8",  "12-9",
                "12-10", "12-11", "12-12", "12-13", "12-14", "12-18", "12-19",
                "12-20", "12-21", "12-22", "12-25", "12-26", "12-27", "12-28"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'investment_income',
        'strict' => '0',
        'level' => 'field',
        'name' => 'investment_income_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "12-18", "12-19", "12-20", "12-21", "12-22"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'job_title',
        'strict' => '0',
        'level' => 'field',
        'name' => 'job_title_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "12-28"
            ]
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
            "kinds" => [
                "12-29"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'net_income',
        'strict' => '0',
        'level' => 'field',
        'name' => 'net_income_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "12-25", "12-26", "12-27", "12-28"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'net_standard_pay',
        'strict' => '0',
        'level' => 'field',
        'name' => 'net_standard_pay_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "12-28"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'no_income_reason',
        'strict' => '0',
        'level' => 'field',
        'name' => 'no_income_reason_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "12-23"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'other_benefit_description',
        'strict' => '0',
        'level' => 'field',
        'name' => 'other_benefit_description_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "12-11"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'reporting_period',
        'strict' => '0',
        'level' => 'field',
        'name' => 'reporting_period_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "12-29"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'self_employed_date_registered_abn',
        'strict' => '0',
        'level' => 'field',
        'name' => 'self_employed_date_registered_abn_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [
                "12-29"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'self_employed_date_registered_gst',
        'strict' => '0',
        'level' => 'field',
        'name' => 'self_employed_date_registered_gst_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => [ "12-29" ],
                        "operator" => "eq"
                    ],
                    [
                        "field" => "self_employed_gst_registered",
                        "value" => "1",
                        "operator" => "eq"
                    ]
                ]
            ],
            "else" => [
                "field" => "self_employed_date_registered_gst",
                "value" => "",
                "operator" => "empty"
            ],
            "then" => [
                "field" => "self_employed_date_registered_gst",
                "value" => "",
                "operator" => "required"
            ],
            "error" => "Income of this kind require the \'self_employed_date_registered_gst\' field to be populated if \'self_employed_gst_registered \' is set to TRUE. Otherwise, \'self_employed_date_registered_gst\' must be left blank."
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'self_employed_gst_registered',
        'strict' => '0',
        'level' => 'field',
        'name' => 'self_employed_gst_registered_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "12-29" ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'overtime_pay_monthly_net',
        'strict' => '0',
        'level' => 'field',
        'name' => 'overtime_pay_monthly_net_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => ["12-28"],
                        "operator" => "eq"
                    ],
                    [
                        "field" => "overtime_pay_monthly_net",
                        "value" => "null",
                        "operator" => "neq"
                    ]
                ]
            ],
            "else" => [
                "field" => "overtime_pay_monthly_net",
                "value" => "",
                "operator" => "empty"
            ],
            "then" => [
                "field" => "overtime_pay_monthly_net",
                "value" => "",
                "operator" => "required"
            ],
            "error" => "Income of this kind require the \'overtime_pay_monthly_net\' field to be populated if \'overtime_pay_monthly_net \' is set to null. Otherwise, \'overtime_pay_monthly_net\' must be left blank."
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'work_allowance_net_monthly',
        'strict' => '0',
        'level' => 'field',
        'name' => 'work_allowance_net_monthly_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => [ "12-28" ],
                        "operator" => "eq"
                    ],
                    [
                        "field" => "work_allowance_net_monthly",
                        "value" => "null",
                        "operator" => "neq"
                    ]
                ]
            ],
            "else" => [
                "field" => "work_allowance_net_monthly",
                "value" => "",
                "operator" => "empty"
            ],
            "then" => [
                "field" => "work_allowance_net_monthly",
                "value" => "",
                "operator" => "required"
            ],
            "error" => "Income of this kind require the \'work_allowance_net_monthly\' field to be populated if \'work_allowance_net_monthly \' is set to null. Otherwise, \'work_allowance_net_monthly\' must be left blank."
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'depreciation',
        'strict' => '0',
        'level' => 'field',
        'name' => 'depreciation_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => [ "12-29" ],
                        "operator" => "eq"
                    ],
                    [
                        "field" => "application.loan.kind.id",
                        "value" => [ "2-2", "2-3", "2-4", "2-6" ],
                        "operator" => "eq"
                    ]
                ]
            ],
            "else" => [
                "field" => "depreciation",
                "value" => "",
                "operator" => "empty"
            ],
            "then" => [
                "field" => "depreciation",
                "value" => "0",
                "operator" => "gt"
            ],
            "error" => "Income of this kind require the \'depreciation\' field to be populated if \'loan type \' is set to Commercial. Otherwise, \'depreciation\' must be left blank."
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'gross_annual_income',
        'strict' => '0',
        'level' => 'field',
        'name' => 'gross_annual_income_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => [ "12-29" ],
                        "operator" => "eq"
                    ],
                    [
                        "field" => "application.loan.kind.id",
                        "value" => [ "2-5" ],
                        "operator" => "eq"
                    ]
                ]
            ],
            "else" => [
                "field" => "gross_annual_income",
                "value" => "",
                "operator" => "empty"
            ],
            "then" => [
                "field" => "gross_annual_income",
                "value" => "0",
                "operator" => "gt"
            ],
            "error" => "Income of this kind require the \'gross_annual_income\' field to be populated if \'loan type \' is set to Consumer. Otherwise, \'gross_annual_income\' must be left blank."
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'net_monthly_amount',
        'strict' => '0',
        'level' => 'field',
        'name' => 'net_monthly_amount_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => [ "12-29" ],
                        "operator" => "eq"
                    ],
                    [
                        "field" => "application.loan.kind.id",
                        "value" => [ "2-5" ],
                        "operator" => "eq"
                    ]
                ]
            ],
            "else" => [
                        "field" => "net_monthly_amount",
                        "value" => "",
                        "operator" => "empty"
                    ],
            "then" => [
                        "field" => "net_monthly_amount",
                        "value" => "0",
                        "operator" => "gt"
                    ],
            "error" => "Income of this kind require the \'net_monthly_amount\' field to be populated if \'loan type \' is set to Consumer. Otherwise, \'net_monthly_amount\' must be left blank."
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'profit_before_tax_annual',
        'strict' => '0',
        'level' => 'field',
        'name' => 'profit_before_tax_annual_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => [ "12-29" ],
                        "operator" => "eq"
                    ],
                    [
                        "field" => "application.loan.kind.id",
                        "value" => [ "2-2", "2-3", "2-4", "2-6" ],
                        "operator" => "eq"
                    ]
                ]
            ],
            "else" => [
                "field" => "profit_before_tax_annual",
                "value" => "",
                "operator" => "empty"
            ],
            "then" => [
                "field" => "profit_before_tax_annual",
                "value" => "0",
                "operator" => "gt"
            ],
            "error" => "Income of this kind require the \'profit_before_tax_annual\' field to be populated if \'loan type \' is set to Commercial. Otherwise, \'profit_before_tax_annual\' must be left blank."
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'revenue',
        'strict' => '0',
        'level' => 'field',
        'name' => 'revenue_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => [ "12-29" ],
                        "operator" => "eq"
                    ],
                    [
                        "field" => "application.loan.kind.id",
                        "value" => [ "2-2", "2-3", "2-4", "2-6" ],
                        "operator" => "eq"
                    ]
                ]
            ],
            "else" => [
                        "field" => "revenue",
                        "value" => "",
                        "operator" => "empty"
                    ],
            "then" => [
                        "field" => "revenue",
                        "value" => "0",
                        "operator" => "gt"
                    ],
            "error" => "Income of this kind require the \'revenue\' field to be populated if \'loan type \' is set to Commercial. Otherwise, \'revenue\' must be left blank."
        ]
    ]
);
