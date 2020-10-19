<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

$resource = 'people';

return [
    [
        "id" => '1',
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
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
        "id" => '2',
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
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
        "id" => '3',
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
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
        "id" => '4',
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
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
        "id" => '5',
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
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
        "id" => '6',
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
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
        "id" => '7',
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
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
        "id" => '8',
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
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
        "id" => '9',
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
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
        "id" => '10',
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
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
        "id" => '11',
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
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
        "id" => '12',
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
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
        "id" => '13',
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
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
        "id" => '14',
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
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
        "id" => '15',
        'resource' => $resource,
        "field_id" => "4-1", // first_name
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["4-2"]
        ]
    ],
    [
        "id" => '16',
        'resource' => $resource,
        "field_id" => "4-3", // last_name
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["4-2"]
        ]
    ],
    [
        "id" => '17',
        'resource' => $resource,
        "field_id" => "4-4", // date_of_birth
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["4-2"]
        ]
    ],
    [
        "id" => '18',
        'resource' => $resource,
        "field_id" => "4-5", // marital_status
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["4-2"]
        ]
    ],
    [
        "id" => '19',
        'resource' => $resource,
        "field_id" => "4-6", // number_of_dependants
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["4-2"]
        ]
    ],
    [
        "id" => '20',
        'resource' => $resource,
        "field_id" => "4-7", // age_of_dependants
        'strict' => '0',
        'level' => 'field',
        'validator' => 'IfThenElseCondition',
        'data' => [
            "if" => [
                "function" => "and",
                "conditions" =>  [
                    [
                        "field" => "kind.id",
                        "value" => ["4-1"],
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
        "id" => '21',
        'resource' => $resource,
        "field_id" => "4-8", // mobile_phone
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["4-2"]]
    ],
    [
        "id" => '22',
        'resource' => $resource,
        "field_id" => "4-10", // email
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["4-2"]]
    ],
    [
        "id" => '23',
        'resource' => $resource,
        "field_id" => "4-11", // primary_country_of_citizenship
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["4-2"]]
    ],
    [
        "id" => '24',
        'resource' => $resource,
        "field_id" => "4-14", // previous_bankrupt
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["4-2"]]
    ],
    [
        "id" => '25',
        'resource' => $resource,
        "field_id" => "4-18", // medicare_number
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["4-2"]]
    ],
    [
        "id" => '26',
        'resource' => $resource,
        "field_id" => "4-19", // drivers_licence_number
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["4-2"]]
    ],
    [
        "id" => '27',
        'resource' => $resource,
        "field_id" => "4-20", // drivers_licence_state
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["4-2"]]
    ],
    [
        "id" => '28',
        'resource' => $resource,
        "field_id" => "4-22", // drivers_licence_expiry
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["4-2"]]
    ],
    [
        "id" => '29',
        'resource' => $resource,
        "field_id" => "4-25", // gender
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["4-2"]]
    ],
    [
        "id" => '30',
        'resource' => $resource,
        "field_id" => "4-26", // credit_status
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => ["kinds" => ["4-2"]]
    ],
    [
        "id" => "31",
        "resource" => $resource,
        "strict" => "0",
        "level" => "field",
        "field_id" => "4-1", // first_name"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "32",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-1", // first_name"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "33",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-1", // first_name"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:40"
        ]
    ],
    [
        "id" => "34",
        "resource" => $resource,
        "strict" => "0",
        "level" => "field",
        "field_id" => "4-3", // last_name"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "35",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-3", // last_name"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "36",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-3", // last_name"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:40"
        ]
    ],
    [
        "id" => "37",
        "resource" => $resource,
        "strict" => "0",
        "level" => "field",
        "field_id" => "4-4", // date_of_birth"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "38",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-4", // date_of_birth"
        "validator" => "Laravel",
        "data" => [
            "rule" => "date"
        ]
    ],
    [
        "id" => "39",
        "resource" => $resource,
        "strict" => "0",
        "level" => "field",
        "field_id" => "4-5", // marital_status"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "40",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-5", // marital_status"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "41",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-5", // marital_status"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "42",
        "resource" => $resource,
        "strict" => "0",
        "level" => "field",
        "field_id" => "4-6", // number_of_dependants"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "43",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-6", // number_of_dependants"
        "validator" => "Laravel",
        "data" => [
            "rule" => "integer"
        ]
    ],
    [
        "id" => "44",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-6", // number_of_dependants"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:100"
        ]
    ],
    [
        "id" => "45",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-7", // age_of_dependants"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "46",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-7", // age_of_dependants"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "47",
        "resource" => $resource,
        "strict" => "0",
        "level" => "field",
        "field_id" => "4-8", // mobile_phone"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "48",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-8", // mobile_phone"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "49",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-8", // mobile_phone"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "50",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-9", // other_phone"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "51",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-9", // other_phone"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "52",
        "resource" => $resource,
        "strict" => "0",
        "level" => "field",
        "field_id" => "4-10", // email"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "53",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-10", // email"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "54",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-10", // email"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "55",
        "resource" => $resource,
        "strict" => "0",
        "level" => "field",
        "field_id" => "4-11", // primary_country_of_citizenship"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "56",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-11", // primary_country_of_citizenship"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "57",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-11", // primary_country_of_citizenship"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "58",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-12", // secondary_country_of_citizenship"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "59",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-12", // secondary_country_of_citizenship"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "60",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-13", // visa_expiry_date"
        "validator" => "Laravel",
        "data" => [
            "rule" => "date"
        ]
    ],
    [
        "id" => "61",
        "resource" => $resource,
        "strict" => "0",
        "level" => "field",
        "field_id" => "4-14", // previous_bankrupt"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "62",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-14", // previous_bankrupt"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "63",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-14", // previous_bankrupt"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:20"
        ]
    ],
    [
        "id" => "64",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-15", // bankruptcy_status"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "65",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-15", // bankruptcy_status"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "66",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-16", // bankruptcy_declared_date"
        "validator" => "Laravel",
        "data" => [
            "rule" => "date"
        ]
    ],
    [
        "id" => "67",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-17", // bankruptcy_discharge_date"
        "validator" => "Laravel",
        "data" => [
            "rule" => "date"
        ]
    ],
    [
        "id" => "68",
        "resource" => $resource,
        "strict" => "0",
        "level" => "field",
        "field_id" => "4-18", // medicare_number"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "69",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-18", // medicare_number"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "70",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-18", // medicare_number"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:20"
        ]
    ],
    [
        "id" => "71",
        "resource" => $resource,
        "strict" => "0",
        "level" => "field",
        "field_id" => "4-19", // drivers_licence_number"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "72",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-19", // drivers_licence_number"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "73",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-19", // drivers_licence_number"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:20"
        ]
    ],
    [
        "id" => "74",
        "resource" => $resource,
        "strict" => "0",
        "level" => "field",
        "field_id" => "4-20", // drivers_licence_state"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "75",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-20", // drivers_licence_state"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "76",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-20", // drivers_licence_state"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "77",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-21", // drivers_licence_card_number"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "78",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-21", // drivers_licence_card_number"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "79",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-22", // drivers_licence_expiry"
        "validator" => "Laravel",
        "data" => [
            "rule" => "date"
        ]
    ],
    [
        "id" => "80",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-23", // passport_number"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "81",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-23", // passport_number"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:100"
        ]
    ],
    [
        "id" => "82",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-24", // passport_expiry"
        "validator" => "Laravel",
        "data" => [
            "rule" => "date"
        ]
    ],
    [
        "id" => "83",
        "resource" => $resource,
        "strict" => "0",
        "level" => "field",
        "field_id" => "4-25", // gender"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "84",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-25", // gender"
        "validator" => "Laravel",
        "data" => [
            "rule" => "integer"
        ]
    ],
    [
        "id" => "85",
        "resource" => $resource,
        "strict" => "0",
        "level" => "field",
        "field_id" => "4-26", // credit_status"
        "validator" => "Laravel",
        "data" => [
            "rule" => "required"
        ]
    ],
    [
        "id" => "86",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-26", // credit_status"
        "validator" => "Laravel",
        "data" => [
            "rule" => "string"
        ]
    ],
    [
        "id" => "87",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-26", // credit_status"
        "validator" => "Laravel",
        "data" => [
            "rule" => "max:255"
        ]
    ],
    [
        "id" => "88",
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'ChildKindRequired',
        'data' => []
    ],
    [
        "id" => "89",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-1", // first_name
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "90",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-2", // middle_name
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "91",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-3", // last_name
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "92",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-4", // date_of_birth
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "93",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-5", // marital_status
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "94",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-6", // number_of_dependants
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "95",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-7", // age_of_dependants
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "96",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-8", // mobile_phone
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "97",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-9", // other_phone
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "98",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-10", // mail
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "99",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-11", // primary_country_of_citizenship
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "100",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-12", // secondary_country_of_citizenship
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "101",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-13", // visa_expiry_date
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "102",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-14", // previous_bankrupt
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "103",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-15", // bankruptcy_status
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "104",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-16", // bankruptcy_declared_date
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "105",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-17", // bankruptcy_discharge_date
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "106",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-18", // medicare_number
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "107",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-19", // drivers_licence_number
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "108",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-20", // drivers_licence_state
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "109",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-21", // drivers_licence_card_number
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "110",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-22", // drivers_licence_expiry
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "111",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-23", // passport_number
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "112",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-24", // passport_expiry
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "113",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-25", // lender
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "114",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-26", // credit_status
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ]
    ],
    [
        "id" => "115",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-5", // marital_status
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', config('values.marital_statuses'))
        ]
    ],
    [
        "id" => "116",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-11", // primary_country_of_citizenship
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', config('values.countries'))
        ]
    ],
    [
        "id" => "117",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-12", // secondary_country_of_citizenship
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', config('values.countries'))
        ]
    ],
    [
        "id" => "118",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-20", // drivers_licence_state
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', config('values.states'))
        ]
    ],
    [
        "id" => "119",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-26", // credit_status
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', config('values.credit_statuses'))
        ]
    ],
    [
        "id" => "120",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-5", // marital_status
        "validator" => "Laravel",
        "data" => [
            "rule" => "sometimes",
        ]
    ],
    [
        "id" => "121",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-11", // primary_country_of_citizenship
        "validator" => "Laravel",
        "data" => [
            "rule" => "sometimes",
        ]
    ],
    [
        "id" => "122",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-12", // secondary_country_of_citizenship
        "validator" => "Laravel",
        "data" => [
            "rule" => "sometimes",
        ]
    ],
    [
        "id" => "123",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-20", // drivers_licence_state
        "validator" => "Laravel",
        "data" => [
            "rule" => "sometimes",
        ]
    ],
    [
        "id" => "124",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "4-26", // credit_status
        "validator" => "Laravel",
        "data" => [
            "rule" => "sometimes",
        ]
    ],
];
