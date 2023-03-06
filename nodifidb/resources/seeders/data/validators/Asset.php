<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */
$resource = 'assets';

return [
    [
        'id' => '1',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '10-7', // 'being_sold_traded'
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['10-14', '10-16', '10-19', '10-20', '10-21', '10-22', '10-26', '10-28', '10-29',
                    '10-33', '10-35', '10-36', '10-37', '10-39', '10-40', '10-41', '10-42', '10-43',
                    '10-44', '10-45', '10-46', '10-47', '10-48', '10-49', ],
                'optional' => [],

            ],
        ],
    ],
    [
        'id' => '2',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '10-8', // 'covered_by_insurance'
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '10-14', '10-16', '10-19', '10-20', '10-21', '10-22',
                    '10-23', '10-24', '10-25', '10-26', '10-28', '10-29',
                    '10-30', '10-31', '10-33', '10-35', '10-36', '10-37',
                    '10-39', '10-40', '10-41', '10-42', '10-43', '10-44',
                    '10-45', '10-46', '10-47', '10-48', '10-49',
                ],
                'optional' => ['10-6'],
            ],
        ],
    ],
    [
        'id' => '3',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '10-9', // 'description_other'
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '10-8', '10-9', '10-10', '10-11', '10-12', '10-26', '10-45',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '4',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '10-10', // 'financial_institution'
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['10-3', '10-4', '10-5'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '5',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '10-11', // 'make'
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '10-19', '10-20', '10-21', '10-28', '10-29',
                    '10-33', '10-35', '10-36', '10-37', '10-39',
                    '10-40', '10-41', '10-42', '10-43', '10-44',
                    '10-45', '10-46', '10-47', '10-48', '10-49',
                ],
                'optional' => ['10-22,10-23,10-24,10-25,10-26'],
            ],
        ],
    ],
    [
        'id' => '6',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '10-12', // 'model'
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '10-19', '10-20', '10-21', '10-28', '10-29',
                    '10-33', '10-35', '10-36', '10-37', '10-39',
                    '10-40', '10-41', '10-42', '10-43', '10-44',
                    '10-45', '10-46', '10-47', '10-48', '10-49',
                ],
                'optional' => ['10-22,10-23,10-24,10-25,10-26'],
            ],
        ],
    ],
    [
        'id' => '7',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '10-14', // 'year_of_manufacture'
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '10-19', '10-20', '10-21', '10-28', '10-29',
                    '10-33', '10-35', '10-36', '10-37', '10-39',
                    '10-40', '10-41', '10-42', '10-43', '10-44',
                    '10-45', '10-46', '10-47', '10-48', '10-49',
                ],
                'optional' => ['10-22,10-23,10-24,10-25,10-26'],
            ],

        ],
    ],
    [
        'id' => '8',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '10-13', // 'other_institution'
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' => [
                    [
                        'field' => 'kind.id',
                        'value' => ['10-3', '10-4', '10-5'],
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
            'error' => "Assets of this kind require the 'other_institution' field to be populated if 'financial_institution' is set to 'Other Institution'. ".
                        "Otherwise, 'other_institution' must be left blank.",
        ],
    ],
    [
        'id' => '9',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedRequiredByKinds',
        'data' => [
            'validatable' => [
                'kinds' => ['10-14', '10-16'],
            ],
            'related' => [
                'relationship' => 'address',
                'min' => 1,
                'max' => 1,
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
                'kinds' => [
                    '10-19', '10-20', '10-21', '10-22', '10-23',
                    '10-24', '10-25', '10-26', '10-28', '10-29',
                    '10-35', '10-36', '10-37', '10-39', '10-40',
                    '10-41', '10-42', '10-43', '10-44', '10-45',
                    '10-46', '10-47', '10-48', '10-49',
                ],
            ],
            'related' => [
                'relationship' => 'liabilities',
                'min' => null,
                'max' => 1,
                'kinds' => ['13-11'],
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
                'kinds' => ['10-33'],
            ],
            'related' => [
                'relationship' => 'liabilities',
                'min' => null,
                'max' => 1,
                'kinds' => ['13-9', '13-10'],
            ],
        ],
    ],
    [
        'id' => '12',
        'resource' => $resource,
        'field_id' => '10-1', // 'asset_description
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '10-3',  '10-4',  '10-5',  '10-6',  '10-8',  '10-9',  '10-10',
                    '10-11', '10-12', '10-14', '10-16', '10-19', '10-20', '10-21',
                    '10-22', '10-23', '10-24', '10-25', '10-26', '10-28', '10-29',
                    '10-30', '10-31', '10-33', '10-35', '10-36', '10-37', '10-39',
                    '10-40', '10-41', '10-42', '10-43', '10-44', '10-45', '10-46',
                    '10-47', '10-48', '10-49',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '13',
        'resource' => $resource,
        'field_id' => '10-2', // 'asset_value
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '10-3',  '10-4',  '10-5',  '10-6',  '10-8',  '10-9',  '10-10',
                    '10-11', '10-12', '10-14', '10-16', '10-19', '10-20', '10-21',
                    '10-22', '10-23', '10-24', '10-25', '10-26', '10-28', '10-29',
                    '10-30', '10-31', '10-33', '10-35', '10-36', '10-37', '10-39',
                    '10-40', '10-41', '10-42', '10-43', '10-44', '10-45', '10-46',
                    '10-47', '10-48', '10-49',
                ],
                'optional' => [],
            ],

        ],
    ],
    [
        'id' => '14',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '10-1', // asset_description"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '15',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-1', // asset_description"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '16',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-1', // asset_description"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '17',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '10-2', // asset_value"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '18',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-2', // asset_value"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '19',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-3', // bank_account_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '20',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-3', // bank_account_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '21',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-4', // bank_account_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '22',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-4', // bank_account_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:18',
        ],
    ],
    [
        'id' => '23',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-5', // bsb_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '24',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-5', // bsb_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:18',
        ],
    ],
    [
        'id' => '25',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-6', // being_refinanced"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '26',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-6', // being_refinanced"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '27',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-7', // being_sold_traded"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '28',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-7', // being_sold_traded"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '29',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-8', // covered_by_insurance"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '30',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-8', // covered_by_insurance"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '31',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-9', // description_other"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '32',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-9', // description_other"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '33',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-10', // financial_institution"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '34',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-10', // financial_institution"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '35',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-11', // make"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '36',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-11', // make"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '37',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-12', // model"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '38',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-12', // model"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:100',
        ],
    ],
    [
        'id' => '39',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-13', // other_institution"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '40',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-13', // other_institution"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '41',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-14', // year_of_manufacture"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '42',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-14', // year_of_manufacture"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'digits:4',
        ],
    ],
    [
        'id' => '43',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'ChildKindRequired',
        'data' => [],
    ],
    [
        'id' => '44',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-1', // asset_description
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '45',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-2', // asset_value
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '46',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-3', // bank_account_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '47',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-4', // bank_account_number
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '48',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-5', // bsb_number
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '49',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-6', // being_refinanced
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '50',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-7', // being_sold_traded
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '51',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-8', // covered_by_insurance
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '52',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-9', // description_other
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '53',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-10', // financial_institution
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '54',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-11', // make
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '55',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-12', // model
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '56',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-13', // other_institution
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '57',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-14', // year_of_manufacture
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '58',
        'resource' => $resource,
        'field_id' => '10-3', // bank_account_name,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['10-3', '10-4', '10-5'],
            ],
        ],
    ],
    [
        'id' => '59',
        'resource' => $resource,
        'field_id' => '10-4', // bank_account_number,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['10-3', '10-4', '10-5'],
            ],
        ],
    ],
    [
        'id' => '60',
        'resource' => $resource,
        'field_id' => '10-5', // bsb_number,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['10-3', '10-4', '10-5'],
            ],
        ],
    ],
    [
        'id' => '61',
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
        'id' => '62',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-10', // financial_institution
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '63',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '10-10', // financial_institution
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.financial_institutions')),
        ],
    ],
];
