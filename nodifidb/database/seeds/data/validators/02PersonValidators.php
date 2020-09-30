<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

$resource = 'people';

return [
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'name' => 'three_year_occupancy_history',
        'value' => 'validator',
        'validator' => 'Timespan',
        'data' => [
            "criteria" => [
                "operator" => "gteq",
                "amount" => "3",
                "unit" => "years"
            ],
            "considerables" => [
                "relationship" => "occupancies",
                "start_date_field" => "start_date",
                "end_date_field" => "end_date"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'name' => 'three_year_income_history',
        'value' => 'validator',
        'validator' => 'Timespan',
        'data' => [
            "criteria" => [
                "operator" => "gteq",
                "amount" => "3",
                "unit" => "years"
            ],
            "considerables" => [
                "relationship" => "incomes",
                "start_date_field" => "start_date",
                "end_date_field" => "end_date"
            ]
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'name' => 'no_gaps_in_occupancy_history',
        'value' => 'validator',
        'validator' => 'NoGaps',
        'data' => [
            "criteria" => [
                "operator" => "lteq",
                "amount" => "1"
            ],
            "considerables" => [
                "relationship" => "occupancies",
                "previous_end_date_field" => "end_date",
                "current_start_date_field" => "start_date"
            ],
            "error" => "Previous residency must not have a gap on your current residency"
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'name' => 'no_gaps_in_income_history',
        'value' => 'validator',
        'validator' => 'NoGaps',
        'data' => [
            "criteria" => [
                "operator" => "lt",
                "amount" => "35"
            ],
            "considerables" => [
                "relationship" => "incomes",
                "previous_end_date_field" => "end_date",
                "current_start_date_field" => "start_date"
            ],
            "error" => "Previous income must not have more than 35 days gap on your current income"
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'name' => 'chronological_in_occupancy_history',
        'value' => 'validator',
        'validator' => 'ChronologicalDates',
        'data' => [
            "criteria" => ["operator" => "lteq"],
            "considerables" => [
                "relationship" => "occupancies",
                "previous_end_date_field" => "end_date",
                "current_start_date_field" => "start_date"
            ],
            "error" => "Previous and current residency dates must be in the right order."
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'name' => 'chronological_in_income_history',
        'value' => 'validator',
        'validator' => 'ChronologicalDates',
        'data' => [
            "criteria" => ["operator" => "lteq"],
            "considerables" => [
                "relationship" => "incomes",
                "previous_end_date_field" => "end_date",
                "current_start_date_field" => "start_date"
            ],
            "error" => "Previous and current income dates must be in the right order."
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'name' => 'no_overlap_in_occupancy_history',
        'value' => 'validator',
        'validator' => 'NoOverlap',
        'data' => [
            "criteria" => ["operator" => "neq"],
            "considerables" => [
                "relationship" => "occupancies",
                "previous_end_date_field" => "end_date",
                "current_start_date_field" => "start_date"
            ],
            "error" => "Previous residency must not have an overlap on your current residency."
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'name' => 'complete_dates_in_occupancy',
        'value' => 'validator',
        'validator' => 'CompleteDates',
        'data' => [
            "criteria" => ["operator" => "neq"],
            "considerables" => [
                "relationship" => "occupancies",
                "start_date_field" => "start_date",
                "end_date_field" => "end_date"
            ],
            "error" => "Dates must be complete."
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'name' => 'has_one_current_in_occupancy',
        'value' => 'validator',
        'validator' => 'HasOneCurrent',
        'data' => [
            "criteria" => [
                "operator" => "eq",
                "amount" => "1"
            ],
            "considerables" => [
                "relationship" => "occupancies",
                "is_current_field" => "is_current"
            ],
            "error" => "Residency must have exactly one current address."
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'name' => 'has_one_current_in_income',
        'value' => 'validator',
        'validator' => 'HasOneCurrent',
        'data' => [
            "criteria" => [
                "operator" => "eq",
                "amount" => "1"
            ],
            "considerables" => [
                "relationship" => "incomes",
                "is_current_field" => "is_current"
            ],
            "error" => "Income must have exactly one current income."
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'name' => 'most_recent_in_occupancy_history',
        'value' => 'validator',
        'validator' => 'MostRecent',
        'data' => [
            "criteria" => ["operator" => "lteq"],
            "considerables" => [
                "relationship" => "occupancies",
                "start_date_field" => "start_date",
                "end_date_field" => "end_date",
                "is_current_field" => "is_current"
            ],
            "error" => "Current residency must be the most recent."
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'name' => 'same_numberof_dependants_people',
        'value' => 'validator',
        'validator' => 'SameNumber',
        'data' => [
            "criteria" => ["operator" => "eq"],
            "considerables" => [
                "number_of_dependants_field" => "number_of_dependants",
                "age_of_dependants_field" => "age_of_dependants"
            ],
            "error" => "Number of dependants should match the number of the ages of the dependants."
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'name' => 'has_medicare_number_australian_people',
        'value' => 'validator',
        'validator' => 'HasMedicare',
        'data' => [
            "criteria" => ["operator" => "neq"],
            "considerables" => [
                "primary_country_field" => "primary_country_of_citizenship",
                "secondary_country_field" => "secondary_country_of_citizenship",
                "medicare_number_field" => "medicare_number"
            ],
            "error" => "Primary or secondary citizenship is australian, should have medicare number."
        ]
    ],
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'name' => 'passport_visa_required_non_australian_people',
        'value' => 'validator',
        'validator' => 'NonAustralian',
        'data' => [
            "criteria" => ["operator" => "neq"],
            "considerables" => [
                "primary_country_field" => "primary_country_of_citizenship",
                "visa_sub_class_id_field" => "visa_sub_class_id",
                "passport_number_field" => "passport_number"
            ],
            "error" => "Primary passport number and visa subclass is validator if primary citizenship is not Australia and New Zealand."
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'first_name',
        'strict' => '0',
        'level' => 'field',
        'name' => 'first_name_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "4-2" ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'last_name',
        'strict' => '0',
        'level' => 'field',
        'name' => 'last_name_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "4-2" ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'date_of_birth',
        'strict' => '0',
        'level' => 'field',
        'name' => 'date_of_birth_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "4-2" ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'marital_status',
        'strict' => '0',
        'level' => 'field',
        'name' => 'marital_status_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "4-2" ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'number_of_dependants',
        'strict' => '0',
        'level' => 'field',
        'name' => 'number_of_dependants_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => [ "4-2" ]
        ]
    ],
    [
        'resource' => $resource,
        'field' => 'age_of_dependants',
        'strict' => '0',
        'level' => 'field',
        'name' => 'age_of_dependants_conditionally_required',
        'value' => 'validator',
        'validator' => 'IfThenElseCondition',
        'data' => [
                    "if" => [
                                "function" => "and",
                                "conditions" =>  [
                                            [
                                                "field" => "kind.id",
                                                "value" => [ "4-1" ],
                                                "operator" => "eq"
                                            ],
                                            [
                                                "field" => "number_of_dependants",
                                                "value" => "0",
                                                "operator" => "gt"
                                            ]
                                        ]
                            ],
                    "else" => [
                                "field" => "age_of_dependants",
                                "value" => "",
                                "operator" => "empty"
                            ],
                    "then" => [
                                "field" => "age_of_dependants",
                                "value" => "",
                                "operator" => "required"
                            ],
                    "error" => "Person of this kind require the \'age_of_dependants\' field to be populated if \'number_of_dependants\' is set to \'null\'. Otherwise, \'age_of_dependants\' must be left blank."
                ]
    ],
    [
        'resource' => $resource,
        'field' => 'mobile_phone',
        'strict' => '0',
        'level' => 'field',
        'name' => 'mobile_phone_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [ "kinds" => ["4-2"] ]
    ],
    [
        'resource' => $resource,
        'field' => 'email',
        'strict' => '0',
        'level' => 'field',
        'name' => 'email_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [ "kinds" => ["4-2"] ]
    ],
    [
        'resource' => $resource,
        'field' => 'primary_country_of_citizenship',
        'strict' => '0',
        'level' => 'field',
        'name' => 'primary_country_of_citizenship_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [ "kinds" => ["4-2"] ]
    ],
    [
        'resource' => $resource,
        'field' => 'previous_bankrupt',
        'strict' => '0',
        'level' => 'field',
        'name' => 'previous_bankrupt_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [ "kinds" => ["4-2"] ]
    ],
    [
        'resource' => $resource,
        'field' => 'medicare_number',
        'strict' => '0',
        'level' => 'field',
        'name' => 'medicare_number_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [ "kinds" => ["4-2"] ]
    ],
    [
        'resource' => $resource,
        'field' => 'drivers_licence_number',
        'strict' => '0',
        'level' => 'field',
        'name' => 'drivers_licence_number_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [ "kinds" => ["4-2"] ]
    ],
    [
        'resource' => $resource,
        'field' => 'drivers_licence_state',
        'strict' => '0',
        'level' => 'field',
        'name' => 'drivers_licence_state_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [ "kinds" => ["4-2"] ]
    ],
    [
        'resource' => $resource,
        'field' => 'drivers_licence_expiry',
        'strict' => '0',
        'level' => 'field',
        'name' => 'drivers_licence_expiry_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [ "kinds" => ["4-2"] ]
    ],
    [
        'resource' => $resource,
        'field' => 'gender',
        'strict' => '0',
        'level' => 'field',
        'name' => 'gender_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [ "kinds" => ["4-2"] ]
    ],
    [
        'resource' => $resource,
        'field' => 'credit_status',
        'strict' => '0',
        'level' => 'field',
        'name' => 'credit_status_required',
        'value' => 'validator',
        'validator' => 'RequiredByKinds',
        'data' => [ "kinds" => ["4-2"] ]
    ]
];