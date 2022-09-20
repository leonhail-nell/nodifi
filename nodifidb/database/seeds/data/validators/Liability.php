<?php

$resource = 'liabilities';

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
                'kinds' => ['13-3'],
            ],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-11'],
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
            'validatable' => ['kinds' => ['13-4']],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-12'],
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
            'validatable' => ['kinds' => ['13-5']],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-13'],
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
            'validatable' => ['kinds' => ['13-6']],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-14'],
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
            'validatable' => ['kinds' => ['13-7']],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-15'],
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
            'validatable' => ['kinds' => ['13-9', '13-10']],
            'related' => [
                'relationship' => 'assets',
                'min' => 1,
                'max' => 1,
                'kinds' => ['10-33'],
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
            'validatable' => ['kinds' => ['13-10']],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-18'],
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
            'validatable' => [
                'kinds' => ['13-11'],
            ],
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
        'id' => '9',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => [
                'kinds' => ['13-11'],
            ],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-21'],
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
            'validatable' => [
                'kinds' => ['13-13'],
            ],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-23'],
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
            'validatable' => [
                'kinds' => ['13-14', '13-19'],
            ],
            'related' => [
                'relationship' => 'assets',
                'min' => 1,
                'max' => 1,
                'kinds' => ['10-14', '10-16'],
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
            'validatable' => [
                'kinds' => ['13-14'],
            ],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-24'],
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
            'validatable' => [
                'kinds' => ['13-15'],
            ],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-25'],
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
            'validatable' => [
                'kinds' => ['13-16'],
            ],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-26'],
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
            'validatable' => [
                'kinds' => ['13-17'],
            ],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-27'],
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
            'validatable' => [
                'kinds' => ['13-19'],
            ],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-29'],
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
            'validatable' => [
                'kinds' => ['13-20'],
            ],
            'related' => [
                'relationship' => 'assets',
                'min' => 1,
                'max' => 1,
                'kinds' => ['10-14'],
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
            'validatable' => [
                'kinds' => ['13-20'],
            ],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-30'],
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
            'validatable' => [
                'kinds' => ['13-20'],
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
        'id' => '20',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => [
                'kinds' => ['13-21'],
            ],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-6'],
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
            'validatable' => [
                'kinds' => ['13-23'],
            ],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-32'],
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
            'validatable' => [
                'kinds' => ['13-24'],
            ],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-33'],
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
            'validatable' => [
                'kinds' => ['13-25'],
            ],
            'related' => [
                'relationship' => 'expenses',
                'min' => 1,
                'max' => 1,
                'kinds' => ['11-34'],
            ],
        ],
    ],
    [
        'id' => '24',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '13-1', // 'amount_financed',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '13-9',  '13-10', '13-11', '13-13', '13-14',
                    '13-15', '13-16', '13-17', '13-19', '13-20',
                    '13-21',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '25',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '13-2', // 'amount_owing',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '13-3',  '13-4',  '13-5',  '13-6',  '13-7',  '13-9',
                    '13-10', '13-11', '13-13', '13-14', '13-15', '13-16',
                    '13-17', '13-19', '13-20', '13-21', '13-23', '13-24',
                    '13-25',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '26',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '13-3', // 'credit_limit',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['13-3', '13-4', '13-5', '13-6', '13-7'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '27',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '13-4', // 'description_other',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['13-11', '13-15', '13-24'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '28',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '13-5', // 'end_date',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '13-9',  '13-10', '13-11', '13-13', '13-14',
                    '13-15', '13-16', '13-17', '13-19', '13-20',
                    '13-21', '13-23', '13-24', '13-25',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '29',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '13-6', // 'financial_institution',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '13-3',  '13-4',  '13-5',  '13-6',  '13-7',  '13-9',
                    '13-10', '13-11', '13-13', '13-14', '13-15', '13-16',
                    '13-17', '13-19', '13-20', '13-21',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '30',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '13-7', // 'interest_rate',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' =>  [
                    '13-9',  '13-10', '13-11', '13-13', '13-14', '13-15',
                    '13-16', '13-17', '13-19', '13-20', '13-21',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '31',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '13-8', // 'liability_description',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' =>  [
                    '13-3',  '13-4',  '13-5',  '13-6',  '13-7',  '13-9',
                    '13-10', '13-11', '13-13', '13-14', '13-15', '13-16',
                    '13-17', '13-19', '13-20', '13-21', '13-23', '13-24',
                    '13-25',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '32',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '13-10', // 'mortgage_structure',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' =>  ['13-19', '13-20', '13-21'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '33',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '13-11', // 'other_institution',
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' =>  [
                    [
                        'field' => 'kind.id',
                        'value' => [
                            '13-3',  '13-4',  '13-5',  '13-6',  '13-7',  '13-9',
                            '13-10', '13-11', '13-13', '13-14', '13-15', '13-16',
                            '13-17', '13-19', '13-20', '13-21',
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
            'error' => "Liability of this kind require the \'other_institution\' field to be populated if \'number_of_dependants\' is set to \'Other Institution\'. Otherwise, \'other_institution\' must be left blank.",
        ],
    ],
    [
        'id' => '34',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '13-12', // 'to_be_paid_out',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' =>  [
                    '13-3',  '13-4',  '13-5',  '13-6',  '13-7',  '13-9',
                    '13-10', '13-11', '13-13', '13-14', '13-15', '13-16',
                    '13-17', '13-19', '13-20', '13-21', '13-23', '13-24',
                    '13-25',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '35',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-1', // amount_financed"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '36',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '13-2', // amount_owing"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '37',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-2', // amount_owing"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '38',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-3', // credit_limit"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '39',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-4', // description_other"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '40',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-4', // description_other"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '41',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-5', // end_date"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '42',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-6', // financial_institution"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '43',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-6', // financial_institution"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '44',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-7', // interest_rate"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '45',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '13-8', // liability_description"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '46',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-8', // liability_description"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '47',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-8', // liability_description"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '48',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-9', // loan_account_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '49',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-9', // loan_account_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:30',
        ],
    ],
    [
        'id' => '50',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-10', // mortgage_structure"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '51',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-10', // mortgage_structure"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '52',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-11', // other_institution"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '53',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-11', // other_institution"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '54',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '13-12', // to_be_paid_out"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '55',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-12', // to_be_paid_out"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '56',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-12', // to_be_paid_out"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '57',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'ChildKindRequired',
        'data' => [],
    ],
    [
        'id' => '58',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-1', // amount_financed
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '59',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-2', // amount_owing
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '60',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-3', // credit_limit
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '61',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-4', // description_other
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '62',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-5', // end_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '63',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-6', // financial_institution
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '64',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-7', // interest_rate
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
        'field_id' => '13-8', // liability_description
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
        'field_id' => '13-9', // loan_account_number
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
        'field_id' => '13-10', // mortgage_structure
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
        'field_id' => '13-11', // other_institution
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
        'field_id' => '13-12', // to_be_paid_out
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '70',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '13-9', // 'loan_account_number',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' =>  [],
                'optional' => [
                    '13-9',  '13-10', '13-11', '13-13', '13-14', '13-15',
                    '13-16', '13-17', '13-19', '13-20', '13-21',
                ],
            ],
        ],
    ],
    [
        'id' => '71',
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
        'id' => '72',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-10', // mortgage_structure
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.mortgage_structures')),
        ],
    ],
    [
        'id' => '73',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-6', // financial_institution
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.financial_institutions')),
        ],
    ],
    [
        'id' => '74',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-6', // financial_institution
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '75',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-10', // mortgage_structure
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '76',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-5', // end_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '77',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-13', // lender_plenti_is_closed"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '78',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-13', // lender_plenti_is_closed"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '79',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '13-13', // lender_plenti_is_closed"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:1,0',
        ],
    ],
];
