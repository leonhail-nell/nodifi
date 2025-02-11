<?php

use App\Enums\Applications\BankruptcyStatus;
use App\Nodifi\Enum\Values\Country;
use App\Nodifi\Enum\Values\Gender;
/*
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

use App\Nodifi\Enum\Values\MedicareColourOfCard;
use App\Rules\AcceptedEnum;
use Illuminate\Validation\Rules\Enum;

$resource = 'people';

return [
    [
        'id' => '1',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'Timespan',
        'data' => [
            'criteria' => [
                'operator' => 'gteq',
                'amount' => '3',
                'unit' => 'years',
            ],
            'considerables' => [
                'relationship' => 'occupancies',
                'start_date_field' => 'start_date',
                'end_date_field' => 'end_date',
            ],
        ],
    ],
    [
        'id' => '2',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'Timespan',
        'data' => [
            'criteria' => [
                'operator' => 'gteq',
                'amount' => '3',
                'unit' => 'years',
            ],
            'considerables' => [
                'relationship' => 'incomes',
                'start_date_field' => 'start_date',
                'end_date_field' => 'end_date',
            ],
        ],
    ],
    [
        'id' => '3',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'NoGaps',
        'data' => [
            'criteria' => [
                'operator' => 'lteq',
                'amount' => '1',
            ],
            'considerables' => [
                'relationship' => 'occupancies',
                'previous_end_date_field' => 'end_date',
                'current_start_date_field' => 'start_date',
            ],
            'error' => 'Previous residency must not have a gap on your current residency',
        ],
    ],
    [
        'id' => '4',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'NoGaps',
        'data' => [
            'criteria' => [
                'operator' => 'lt',
                'amount' => '35',
            ],
            'considerables' => [
                'relationship' => 'incomes',
                'previous_end_date_field' => 'end_date',
                'current_start_date_field' => 'start_date',
            ],
            'error' => 'Previous income must not have more than 35 days gap on your current income',
        ],
    ],
    [
        'id' => '5',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'ChronologicalDates',
        'data' => [
            'criteria' => ['operator' => 'lteq'],
            'considerables' => [
                'relationship' => 'occupancies',
                'previous_end_date_field' => 'end_date',
                'current_start_date_field' => 'start_date',
            ],
            'error' => 'Previous and current residency dates must be in the right order.',
        ],
    ],
    [
        'id' => '6',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'ChronologicalDates',
        'data' => [
            'criteria' => ['operator' => 'lteq'],
            'considerables' => [
                'relationship' => 'incomes',
                'previous_end_date_field' => 'end_date',
                'current_start_date_field' => 'start_date',
            ],
            'error' => 'Previous and current income dates must be in the right order.',
        ],
    ],
    [
        'id' => '7',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'NoOverlap',
        'data' => [
            'criteria' => ['operator' => 'neq'],
            'considerables' => [
                'relationship' => 'occupancies',
                'previous_end_date_field' => 'end_date',
                'current_start_date_field' => 'start_date',
            ],
            'error' => 'Previous residency must not have an overlap on your current residency.',
        ],
    ],
    [
        'id' => '8',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'CompleteDates',
        'data' => [
            'criteria' => ['operator' => 'neq'],
            'considerables' => [
                'relationship' => 'occupancies',
                'start_date_field' => 'start_date',
                'end_date_field' => 'end_date',
            ],
            'error' => 'Dates must be complete.',
        ],
    ],
    [
        'id' => '9',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'HasOneCurrent',
        'data' => [
            'criteria' => [
                'operator' => 'eq',
                'amount' => '1',
            ],
            'considerables' => [
                'relationship' => 'occupancies',
                'is_current_field' => 'is_current',
            ],
            'error' => 'Residency must have exactly one current address.',
        ],
    ],
    [
        'id' => '10',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'HasOneCurrent',
        'data' => [
            'criteria' => [
                'operator' => 'eq',
                'amount' => '1',
            ],
            'considerables' => [
                'relationship' => 'incomes',
                'is_current_field' => 'is_current',
            ],
            'error' => 'Income must have exactly one current income.',
        ],
    ],
    [
        'id' => '11',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'MostRecent',
        'data' => [
            'criteria' => ['operator' => 'lteq'],
            'considerables' => [
                'relationship' => 'occupancies',
                'start_date_field' => 'start_date',
                'end_date_field' => 'end_date',
                'is_current_field' => 'is_current',
            ],
            'error' => 'Current residency must be the most recent.',
        ],
    ],
    [
        'id' => '12',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'SameNumber',
        'data' => [
            'criteria' => ['operator' => 'eq'],
            'considerables' => [
                'number_of_dependants_field' => 'number_of_dependants',
                'age_of_dependants_field' => 'age_of_dependants',
            ],
            'error' => 'Number of dependants should match the number of the ages of the dependants.',
        ],
    ],
    [
        'id' => '13',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'HasMedicare',
        'data' => [
            'criteria' => ['operator' => 'neq'],
            'considerables' => [
                'primary_country_field' => 'primary_country_of_citizenship',
                'secondary_country_field' => 'secondary_country_of_citizenship',
                'medicare_number_field' => 'medicare_number',
            ],
            'error' => 'Primary or secondary citizenship is australian, should have medicare number.',
        ],
    ],
    [
        'id' => '14',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'NonAustralian',
        'data' => [
            'criteria' => ['operator' => 'neq'],
            'considerables' => [
                'primary_country_field' => 'primary_country_of_citizenship',
                'visa_field' => 'visa',
                'passport_number_field' => 'passport_number',
            ],
            'error' => 'Primary passport number and visa subclass is validated if primary citizenship is not Australia and New Zealand.',
        ],
    ],
    [
        'id' => '15',
        'resource' => $resource,
        'field_id' => '4-1', // first_name
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['4-2'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '16',
        'resource' => $resource,
        'field_id' => '4-3', // last_name
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['4-2'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '17',
        'resource' => $resource,
        'field_id' => '4-4', // date_of_birth
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['4-2'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '18',
        'resource' => $resource,
        'field_id' => '4-5', // marital_status
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['4-2'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '19',
        'resource' => $resource,
        'field_id' => '4-6', // number_of_dependants
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['4-2'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '20',
        'resource' => $resource,
        'field_id' => '4-7', // age_of_dependants
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' => [
                    [
                        'field' => 'kind.id',
                        'value' => ['4-1'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'number_of_dependants',
                        'value' => '0',
                        'operator' => 'gt',
                    ],
                ],
            ],
            'else' => [
                'field' => 'age_of_dependants',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'age_of_dependants',
                'value' => '',
                'operator' => 'required',
            ],
            'error' => "Person of this kind require the \'age_of_dependants\' field to be populated if \'number_of_dependants\' is set to \'null\'. Otherwise, \'age_of_dependants\' must be left blank.",
        ],
    ],
    [
        'id' => '21',
        'resource' => $resource,
        'field_id' => '4-8', // mobile_phone
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['4-2'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '22',
        'resource' => $resource,
        'field_id' => '4-10', // email
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['4-2'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '23',
        'resource' => $resource,
        'field_id' => '4-11', // primary_country_of_citizenship
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['4-2'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '24',
        'resource' => $resource,
        'field_id' => '4-14', // previous_bankrupt
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['4-2'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '25',
        'resource' => $resource,
        'field_id' => '4-18', // medicare_number
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['4-2'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '26',
        'resource' => $resource,
        'field_id' => '4-19', // drivers_licence_number
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['4-2'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '27',
        'resource' => $resource,
        'field_id' => '4-20', // drivers_licence_state
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['4-2'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '28',
        'resource' => $resource,
        'field_id' => '4-22', // drivers_licence_expiry
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['4-2'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '29',
        'resource' => $resource,
        'field_id' => '4-25', // gender
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['4-2'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '30',
        'resource' => $resource,
        'field_id' => '4-26', // credit_status
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['4-2'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '31',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '4-1', // first_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '32',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-1', // first_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '33',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-1', // first_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:40',
        ],
    ],
    [
        'id' => '34',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '4-3', // last_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '35',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-3', // last_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '36',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-3', // last_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:40',
        ],
    ],
    [
        'id' => '37',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '4-4', // date_of_birth"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '38',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-4', // date_of_birth"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '39',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '4-5', // marital_status"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '40',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-5', // marital_status"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '41',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-5', // marital_status"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '42',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '4-6', // number_of_dependants"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '43',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-6', // number_of_dependants"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '44',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-6', // number_of_dependants"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:100',
        ],
    ],
    [
        'id' => '45',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-7', // age_of_dependants"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '46',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-7', // age_of_dependants"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '47',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '4-8', // mobile_phone"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '48',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-8', // mobile_phone"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '49',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-8', // mobile_phone"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '50',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-9', // other_phone"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '51',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-9', // other_phone"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '52',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '4-10', // email"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '53',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-10', // email"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '54',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-10', // email"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '55',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '4-11', // primary_country_of_citizenship"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '56',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-11', // primary_country_of_citizenship"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '57',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-11', // primary_country_of_citizenship"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '58',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-12', // secondary_country_of_citizenship"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '59',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-12', // secondary_country_of_citizenship"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '60',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-13', // visa_expiry_date"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '61',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '4-14', // previous_bankrupt"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '62',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-14', // previous_bankrupt"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '63',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-14', // previous_bankrupt"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '65',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-15', // bankruptcy_status"
        'validator' => 'Rule',
        'data' => [
            'rule' => [Enum::class, BankruptcyStatus::class],
        ],
    ],
    [
        'id' => '66',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-16', // bankruptcy_declared_date"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '67',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-17', // bankruptcy_discharge_date"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '68',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '4-18', // medicare_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '69',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-18', // medicare_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '70',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-18', // medicare_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '71',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '4-19', // drivers_licence_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '72',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-19', // drivers_licence_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '73',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-19', // drivers_licence_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '74',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '4-20', // drivers_licence_state"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '75',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-20', // drivers_licence_state"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '76',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-20', // drivers_licence_state"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '77',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-21', // drivers_licence_card_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '78',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-21', // drivers_licence_card_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '79',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-22', // drivers_licence_expiry"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '80',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-23', // passport_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '81',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-23', // passport_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:100',
        ],
    ],
    [
        'id' => '82',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-24', // passport_expiry"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '83',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '4-25', // gender"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '84',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-25', // gender"
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, Gender::class],
        ],
    ],
    [
        'id' => '85',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '4-26', // credit_status"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '86',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-26', // credit_status"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '87',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-26', // credit_status"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '88',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'ChildKindRequired',
        'data' => [],
    ],
    [
        'id' => '89',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-1', // first_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '90',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-2', // middle_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '91',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-3', // last_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '92',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-4', // date_of_birth
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '93',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-5', // marital_status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '94',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-6', // number_of_dependants
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '95',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-7', // age_of_dependants
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '96',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-8', // mobile_phone
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '97',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-9', // other_phone
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '98',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-10', // mail
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '99',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-11', // primary_country_of_citizenship
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '100',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-12', // secondary_country_of_citizenship
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '101',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-13', // visa_expiry_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '102',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-14', // previous_bankrupt
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '103',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-15', // bankruptcy_status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '104',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-16', // bankruptcy_declared_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '105',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-17', // bankruptcy_discharge_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '106',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-18', // medicare_number
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '107',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-19', // drivers_licence_number
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '108',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-20', // drivers_licence_state
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '109',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-21', // drivers_licence_card_number
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '110',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-22', // drivers_licence_expiry
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '111',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-23', // passport_number
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '112',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-24', // passport_expiry
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '113',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-25', // lender
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '114',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-26', // credit_status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '115',
        'resource' => $resource,
        'field_id' => '4-9', // other_phone
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['4-2'],
            ],
        ],
    ],
    [
        'id' => '116',
        'resource' => $resource,
        'field_id' => '4-12', // secondary_country_of_citizenship
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['4-2'],
            ],
        ],
    ],
    [
        'id' => '117',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'record',
        'validator' => 'RelatedRequired',
        'data' => [
            'related' => [
                'relationship' => 'application',
                'min' => 1,
                'max' => 1,
            ],
        ],
    ],
    [
        'id' => '118',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-12', // secondary_country_of_citizenship
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, Country::class],
        ],
    ],
    [
        'id' => '119',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-20', // drivers_licence_state
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, 'config:values.states'],
        ],
    ],
    [
        'id' => '120',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-26', // credit_status
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, 'config:values.credit_statuses'],
        ],
    ],
    [
        'id' => '121',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-5', // marital_status
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, 'config:values.marital_statuses'],
        ],
    ],
    [
        'id' => '122',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-11', // primary_country_of_citizenship
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, Country::class],
        ],
    ],
    [
        'id' => '123',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-5', // marital_status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '124',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-11', // primary_country_of_citizenship
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '125',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-12', // secondary_country_of_citizenship
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '126',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-20', // drivers_licence_state
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '127',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-26', // credit_status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '128',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-29', // visa
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, 'config:values.visas'],
        ],
    ],
    [
        'id' => '129',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-29', // visa
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '130',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-29', // visa
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '131',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-29', // visa
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '132',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-29', // visa
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '133',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-4', // date_of_birth
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '134',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-13', // visa_expiry_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '135',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-16', // bankruptcy_declared_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '136',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-17', // bankruptcy_discharge_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '137',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-22', // drivers_licence_expiry
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '138',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-24', // passport_expiry
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '139',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-30', // lender_plenti_residency
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '140',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-30', // lender_plenti_residency
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, 'config:values.lenders.plenti.residency'],
        ],
    ],
    [
        'id' => '141',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-30', // lender_plenti_residency
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '142',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-31', // lender_society_one_visa_status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '143',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-31', // lender_society_one_visa_status
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, 'config:values.lenders.society_one.visa_status'],
        ],
    ],
    [
        'id' => '144',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-31', // lender_society_one_visa_status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '146',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-32', // medicare_position_on_card
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '147',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-32', // medicare_position_on_card"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'digits_between:1,2',
        ],
    ],
    [
        'id' => '148',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-28', // comprehensive_credit_score"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '149',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-28', // comprehensive_credit_score"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],

    [
        'id' => '150',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-28', // comprehensive_credit_score"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'min:-999',
        ],
    ],
    [
        'id' => '151',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-28', // comprehensive_credit_score"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:1200',
        ],
    ],
    [
        'id' => '152',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-33', // lender_plenti_forsee_repayment"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '153',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-33', // lender_plenti_forsee_repayment"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '154',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-33', // lender_plenti_forsee_repayment"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:1,0',
        ],
    ],
    [
        'id' => '155',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-34', // passport_issue_date"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '156',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-34', // passport_issue_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '157',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-35', // passport_country_of_issue"
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, Country::class],
        ],
    ],
    [
        'id' => '158',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-35', // passport_country_of_issue
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '159',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-36', // medicare_expiry"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '160',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-36', // medicare_expiry
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '161',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-36', // medicare_expiry
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '162',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-37', // medicare_colour_of_card
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '163',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-37', // medicare_colour_of_card
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, MedicareColourOfCard::class],
        ],
    ],
    [
        'id' => '164',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-38', // lender_pepper_residency
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '165',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-38', // lender_pepper_residency
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '166',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-38', // lender_pepper_residency
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, 'config:values.lenders.pepper.residency_status'],
        ],
    ],
    [
        'id' => '167',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-39', // lender_pepper_purpose
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '168',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-39', // lender_pepper_purpose
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '169',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-39', // lender_pepper_purpose
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, 'config:values.lenders.pepper.applicant_nccp.what_is_the_purpose_of_this_application'],
        ],
    ],
    [
        'id' => '170',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-40', // lender_pepper_term_suit
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '171',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-40', // lender_pepper_term_suit
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '172',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-40', // lender_pepper_term_suit
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, 'config:values.lenders.pepper.applicant_nccp.why_does_this_loan_term_suit_your_requirements'],
        ],
    ],
    [
        'id' => '173',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-41', // lender_pepper_term_suit_details
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '174',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-41', // lender_pepper_term_suit_details
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '175',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-42', // lender_pepper_loan_looking_for
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '176',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-42', // lender_pepper_loan_looking_for
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'array',
        ],
    ],
    [
        'id' => '177',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-43', // lender_pepper_foreseeable_change
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '178',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-43', // lender_pepper_foreseeable_change
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '179',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-43', // lender_pepper_foreseeable_change
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:1,0',
        ],
    ],
    [
        'id' => '180',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-44', // lender_pepper_change_expected
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '181',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-44', // lender_pepper_change_expected
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '182',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-44', // lender_pepper_change_expected
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, 'config:values.lenders.pepper.applicant_nccp.type_of_change_expected'],
        ],
    ],
    [
        'id' => '183',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-45', // lender_pepper_loan_repayment_after_change
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '184',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-45', // lender_pepper_loan_repayment_after_change
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '185',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-46', // lender_pepper_increase_loan_amount
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '186',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-46', // lender_pepper_increase_loan_amount
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '187',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-46', // lender_pepper_increase_loan_amount
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:1,0',
        ],
    ],
    [
        'id' => '188',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-47', // lender_pepper_is_balloon_payment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '189',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-47', // lender_pepper_is_balloon_payment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '190',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-47', // lender_pepper_is_balloon_payment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:1,0',
        ],
    ],
    [
        'id' => '191',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-48', // lender_pepper_balloon_payment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '192',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-48', // lender_pepper_balloon_payment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '193',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-48', // lender_pepper_balloon_payment
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, 'config:values.lenders.pepper.applicant_nccp.what_to_do_with_balloon_payment_at_the_end_of_the_loan_term'],
        ],
    ],
    [
        'id' => '194',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-49', // lender_pepper_reduced_payment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '195',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-49', // lender_pepper_reduced_payment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '196',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-49', // lender_pepper_reduced_payment
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, 'config:values.lenders.pepper.applicant_nccp.why_are_you_looking_at_refinancing'],
        ],
    ],
    [
        'id' => '197',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-50', // lender_pepper_detailed_reason_for_refinance
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '198',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-50', // lender_pepper_detailed_reason_for_refinance
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '199',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-51', // lender_pepper_is_planning_to_retire
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '200',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-51', // lender_pepper_is_planning_to_retire
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '201',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-51', // lender_pepper_is_planning_to_retire
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:1,0',
        ],
    ],
    [
        'id' => '202',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-52', // lender_pepper_response
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required_if:lender-pepper-is-planning-to-retire,1',
        ],
    ],
    [
        'id' => '203',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-52', // lender_pepper_response
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '204',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-52', // lender_pepper_response
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '205',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-52', // lender_pepper_response
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, 'config:values.lenders.pepper.response'],
        ],
    ],
    [
        'id' => '206',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-53', // lender_pepper_details
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required_if:lender-pepper-response,Other',
        ],
    ],
    [
        'id' => '207',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-53', // lender_pepper_details
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '208',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-53', // lender_pepper_details
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '209',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-54', // lender_pepper_relationship
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '210',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-54', // lender_pepper_relationship
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '211',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-54', // lender_pepper_relationship
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, 'config:values.lenders.pepper.relationship'],
        ],
    ],
    [
        'id' => '212',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-55', // other_first_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '213',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-55', // other_first_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '214',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-55', // other_first_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:40',
        ],
    ],
    [
        'id' => '215',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-56', // other_middle_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '216',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-56', // other_middle_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '217',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-56', // other_middle_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:40',
        ],
    ],
    [
        'id' => '218',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-57', // other_last_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '219',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-57', // other_last_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '220',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-57', // other_last_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:40',
        ],
    ],
    [
        'id' => '221',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-58', // lender_wisr_bank_statement_preference"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '222',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-58', // lender_wisr_bank_statement_preference"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '223',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-59', // lender_wisr_illion_document"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '224',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-59', // lender_wisr_illion_document"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '225',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-60', // lender_wisr_has_significant_plan
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'boolean',
        ],
    ],
    [
        'id' => '226',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-61', // lender_wisr_expense_increase_short_term
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'boolean',
        ],
    ],
    [
        'id' => '227',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-62', // lender_wisr_expense_increase_long_term
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'boolean',
        ],
    ],
    [
        'id' => '228',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-63', // lender_wisr_income_decrease_short_term
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'boolean',
        ],
    ],
    [
        'id' => '229',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '4-64', // lender_wisr_income_decrease_long_term
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'boolean',
        ],
    ],
];
