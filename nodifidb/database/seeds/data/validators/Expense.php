<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */
$resource = 'expenses';

return [
    [
        'id' => '1',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => [
                'kinds' => ['11-6', '11-7'],
            ],
            'related' => [
                'relationship' => 'assets',
                'min' => 1,
                'max' => 1,
                'kinds' => ['10-16'],
            ],
        ],
    ],
    [
        'id' => '2',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-6']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-19', '13-21'],
            ],
        ],
    ],
    [
        'id' => '3',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-11']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-3'],
            ],
        ],
    ],
    [
        'id' => '4',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-12']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-4'],
            ],
        ],
    ],
    [
        'id' => '5',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-13']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-5'],
            ],
        ],
    ],
    [
        'id' => '6',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-14']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-6'],
            ],
        ],
    ],
    [
        'id' => '7',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-15']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-7'],
            ],
        ],
    ],
    [
        'id' => '8',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-18', '11-20']],
            'related' => [
                'relationship' => 'assets',
                'min' => 1,
                'max' => 1,
                'kinds' => ['10-33'],
            ],
        ],
    ],
    [
        'id' => '9',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-18']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-9'],
            ],
        ],
    ],
    [
        'id' => '10',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-20']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-10'],
            ],
        ],
    ],
    [
        'id' => '11',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-21']],
            'related' => [
                'relationship' => 'assets',
                'min' => 1,
                'max' => 1,
                'kinds' => [
                    '10-18', '10-19', '10-20', '10-21', '10-22',
                    '10-23', '10-24', '10-25', '10-26', '10-28',
                    '10-29', '10-35', '10-36', '10-37', '10-39',
                    '10-40', '10-41', '10-42', '10-43', '10-44',
                    '10-45', '10-46', '10-47', '10-48', '10-49',
                ],
            ],
        ],
    ],
    [
        'id' => '12',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-21']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-11'],
            ],
        ],
    ],
    [
        'id' => '13',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-23']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-13'],
            ],
        ],
    ],
    [
        'id' => '14',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-24', '11-29']],
            'related' => [
                'relationship' => 'assets',
                'min' => 1,
                'max' => 1,
                'kinds' => ['10-14', '10-16'],
            ],
        ],
    ],
    [
        'id' => '15',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-24']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-14'],
            ],
        ],
    ],
    [
        'id' => '16',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-25']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-15'],
            ],
        ],
    ],
    [
        'id' => '17',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-26']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-16'],
            ],
        ],
    ],
    [
        'id' => '18',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-27']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-17'],
            ],
        ],
    ],
    [
        'id' => '19',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-29']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-19'],
            ],
        ],
    ],
    [
        'id' => '20',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-30']],
            'related' => [
                'relationship' => 'assets',
                'min' => 1,
                'max' => 1,
                'kinds' => ['10-14'],
            ],
        ],
    ],
    [
        'id' => '21',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-30']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-20'],
            ],
        ],
    ],
    [
        'id' => '22',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-32']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-23'],
            ],
        ],
    ],
    [
        'id' => '23',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-33']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-24'],
            ],
        ],
    ],
    [
        'id' => '24',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['11-34']],
            'related' => [
                'relationship' => 'liabilities',
                'min' => 1,
                'max' => 1,
                'kinds' => ['13-25'],
            ],
        ],
    ],
    [
        'id' => '25',
        'resource' => $resource,
        'field_id' => '11-1', // 'expense_group',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '11-3',  '11-4',  '11-5',  '11-6',  '11-7',  '11-8',  '11-9',
                    '11-11', '11-12', '11-13', '11-14', '11-15', '11-16', '11-18',
                    '11-20', '11-21', '11-23', '11-24', '11-25', '11-26', '11-27',
                    '11-29', '11-30', '11-32', '11-33', '11-34',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '26',
        'resource' => $resource,
        'field_id' => '11-2', // 'payment_amount',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '11-3',  '11-4',  '11-5',  '11-6',  '11-7',  '11-8',  '11-9',
                    '11-11', '11-12', '11-13', '11-14', '11-15', '11-18',
                    '11-20', '11-21', '11-23', '11-24', '11-25', '11-26', '11-27',
                    '11-29', '11-30', '11-32', '11-33', '11-34',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '27',
        'resource' => $resource,
        'field_id' => '11-3', // 'payment_frequency',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '11-3',  '11-4',  '11-5',  '11-6',  '11-7',  '11-8',  '11-9',
                    '11-11', '11-12', '11-13', '11-14', '11-15', '11-18',
                    '11-20', '11-21', '11-23', '11-24', '11-25', '11-26', '11-27',
                    '11-29', '11-30', '11-32', '11-33', '11-34',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '28',
        'resource' => $resource,
        'field_id' => '11-4', // 'financial_institution',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '11-6',  '11-11', '11-12', '11-13', '11-14', '11-15',
                    '11-18', '11-20', '11-21', '11-23', '11-24', '11-25',
                    '11-26', '11-27', '11-29', '11-30',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '29',
        'resource' => $resource,
        'field_id' => '11-5', // 'other_institution',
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
                        'value' => [
                            '11-6',  '11-11', '11-12', '11-13', '11-14', '11-15',
                            '11-16', '11-18', '11-20', '11-21', '11-23', '11-24',
                            '11-25', '11-26', '11-27', '11-29', '11-30',
                        ],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'financial_institution',
                        'value' => 'Other Institution',
                        'operator' => 'eq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'other_institution',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'other_institution',
                'value' => '',
                'operator' => 'required',
            ],
            'error' => "Expense of this kind require the 'other_institution' field to be populated if 'number_of_dependants' is set to 'Other Institution'. ".
                "Otherwise, 'other_institution' must be left blank.",
        ],
    ],
    [
        'id' => '30',
        'resource' => $resource,
        'field_id' => '11-6', // 'to_be_paid_out',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '11-11', '11-12', '11-13', '11-14', '11-15', '11-18',
                    '11-20', '11-21', '11-23', '11-24', '11-25', '11-26',
                    '11-27', '11-29', '11-30', '11-32', '11-33', '11-34',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '31',
        'resource' => $resource,
        'field_id' => '11-7', // 'living_food_and_clothing',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['11-16'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '32',
        'resource' => $resource,
        'field_id' => '11-8', // 'living_transport',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['11-16'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '33',
        'resource' => $resource,
        'field_id' => '11-9', // 'living_utilities_and_rates',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['11-16'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '34',
        'resource' => $resource,
        'field_id' => '11-10', // 'living_lifestyle',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['11-16'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '35',
        'resource' => $resource,
        'field_id' => '11-11', // 'living_tv_and_communications',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['11-16'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '36',
        'resource' => $resource,
        'field_id' => '11-12', // 'living_child_care_fees',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['11-16'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '37',
        'resource' => $resource,
        'field_id' => '11-13', // 'living_family_maintenance',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['11-16'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '38',
        'resource' => $resource,
        'field_id' => '11-14', // 'living_insurance',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['11-16'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '39',
        'resource' => $resource,
        'field_id' => '11-15', // 'living_education',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['11-16'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '40',
        'resource' => $resource,
        'field_id' => '11-16', // 'living_other_living_expenses',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['11-16'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '41',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '11-1', // expense_group"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '42',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-1', // expense_group"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '43',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-1', // expense_group"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '44',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-2', // payment_amount"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '45',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-3', // payment_frequency"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '46',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-3', // payment_frequency"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '47',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-4', // financial_institution
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '48',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-4', // financial_institution"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '49',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-5', // other_institution"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '50',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-5', // other_institution"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '51',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-6', // to_be_paid_out"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '52',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-6', // to_be_paid_out"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '53',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-7', // living_food_and_clothing"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '54',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-8', // living_transport"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '55',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-9', // living_utilities_and_rates"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '56',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-10', // living_lifestyle"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '57',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-11', // living_tv_and_communications"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '58',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-12', // living_child_care_fees"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '59',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-13', // living_family_maintenance"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '60',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-14', // living_insurance"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '61',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-15', // living_education"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '62',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-16', // living_other_living_expenses"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '63',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'ChildKindRequired',
        'data' => [],
    ],
    [
        'id' => '64',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-1', // expense_group
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '65',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-2', // payment_amount
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '66',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-3', // payment_frequency
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '67',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-4', // financial_institution
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '68',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-5', // other_institution
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '69',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-6', // to_be_paid_out
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '70',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-7', // living_food_and_clothing
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '71',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-8', // living_transport
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '72',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-9', // living_utilities_and_rates
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '73',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-10', // living_lifestyle
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '74',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-11', // living_tv_and_communications
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '75',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-12', // living_child_care_fees
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '76',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-13', // living_family_maintenance
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '77',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-14', // living_insurance
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '78',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-15', // living_education
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '79',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-16', // living_other_living_expenses
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '80',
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
        'id' => '81',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-1', // expense_group
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.expense_groups')),
        ],
    ],
    [
        'id' => '82',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-3', // payment_frequency
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.frequencies')),
        ],
    ],
    [
        'id' => '83',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-4', // financial_institution
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.financial_institutions')),
        ],
    ],
    [
        'id' => '84',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-1', // expense_group
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '85',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-3', // payment_frequency
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '86',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-4', // financial_institution
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '87',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-17', // lender_now_finance_accommodations_payed_by_partner
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '88',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-18', // lender_now_finance_living_expenses_payed_by_partner
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '89',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-19', // lender_pepper_living_basic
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
        'field_id' => '11-19', // lender_pepper_living_basic
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '91',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-20', // lender_pepper_living_clothing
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
        'field_id' => '11-20', // lender_pepper_living_clothing
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '93',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-21', // lender_pepper_living_household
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
        'field_id' => '11-21', // lender_pepper_living_household
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '95',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-22', // lender_pepper_living_travel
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
        'field_id' => '11-22', // lender_pepper_living_travel
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '97',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-23', // lender_pepper_living_additional_vehicle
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
        'field_id' => '11-23', // lender_pepper_living_additional_vehicle
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '99',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-24', // lender_pepper_living_utilities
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
        'field_id' => '11-24', // lender_pepper_living_utilities
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '101',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-25', // lender_pepper_living_owner_occupied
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
        'field_id' => '11-25', // lender_pepper_living_owner_occupied
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '103',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-26', // lender_pepper_living_investment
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
        'field_id' => '11-26', // lender_pepper_living_investment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '105',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-27', // lender_pepper_living_home_insurance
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
        'field_id' => '11-27', // lender_pepper_living_home_insurance
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '107',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-28', // lender_pepper_living_vehicle_insurance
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
        'field_id' => '11-28', // lender_pepper_living_vehicle_insurance
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '109',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-29', // lender_pepper_living_life_insurance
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
        'field_id' => '11-29', // lender_pepper_living_life_insurance
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '111',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-30', // lender_pepper_living_medical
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
        'field_id' => '11-30', // lender_pepper_living_medical
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '113',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-31', // lender_pepper_living_description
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
        'field_id' => '11-31', // lender_pepper_living_description
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '115',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-32', // lender_wisr_living_car_home_insurance
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '116',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-32', // lender_wisr_living_car_home_insurance
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '117',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-33', // lender_wisr_living_car_motorbike_registration
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '118',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-33', // lender_wisr_living_car_motorbike_registration
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '119',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-34', // lender_wisr_living_clothing
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '120',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-34', // lender_wisr_living_clothing
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '121',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-35', // lender_wisr_living_council_rates
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '122',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-35', // lender_wisr_living_council_rates
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '123',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-36', // lender_wisr_living_entertainment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '124',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-36', // lender_wisr_living_entertainment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '125',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-37', // lender_wisr_living_basic
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '126',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-37', // lender_wisr_living_basic
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '127',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-38', // lender_wisr_living_household
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '128',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-38', // lender_wisr_living_household
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '129',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-39', // lender_wisr_living_health_insurance
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '130',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-39', // lender_wisr_living_health_insurance
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '131',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-40', // lender_wisr_living_petrol_maintenance
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '132',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-40', // lender_wisr_living_petrol_maintenance
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '133',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-41', // lender_wisr_living_phone_internet
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '134',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-41', // lender_wisr_living_phone_internet
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '135',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-42', // lender_wisr_living_second_car_motorbike
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '136',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-42', // lender_wisr_living_second_car_motorbike
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '137',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-43', // lender_wisr_living_transportation_other
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '138',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-43', // lender_wisr_living_transportation_other
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '139',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-44', // lender_wisr_living_utilities
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '140',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '11-44', // lender_wisr_living_utilities
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
];
