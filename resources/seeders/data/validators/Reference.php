<?php

$resource = 'references';

return [
    [
        'id' => '1',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedRequiredByKinds',
        'data' => [
            'validatable' => [
                'kinds' => ['6-2', '6-3', '6-4', '6-5'],
            ],
            'related' => [
                'relationship' => 'address',
                'min' => 1,
                'max' => 1,
            ],
        ],
    ],

    [
        'id' => '2',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '6-3', // 'is_business',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['6-2', '6-3', '6-4'],
                'optional' => [],
            ],
        ],
    ],

    [
        'id' => '3',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '6-4', // 'phone',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['6-2', '6-3', '6-4', '6-5'],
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
        'field_id' => '6-1', // 'business_name',
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' => [
                    [
                        'field' => 'kind.id',
                        'value' => ['6-2', '6-3', '6-4'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'is_business',
                        'value' => '1',
                        'operator' => 'eq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'business_name',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'business_name',
                'value' => '',
                'operator' => 'required',
            ],
            'error' => "Reference of this kind require the \'business_name\' field to be populated if \'is_business \' is set to \'null\'. Otherwise, \'business_name\' must be left blank.",
        ],
    ],
    [
        'id' => '5',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '6-5', // 'date',
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' => [
                    [
                        'field' => 'kind.id',
                        'value' => ['6-2', '6-3', '6-4', '6-5'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'date',
                        'value' => "date('Y-m-d')",
                        'operator' => 'eq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'date',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'date',
                'value' => '',
                'operator' => 'required',
            ],
            'error' => "Reference of this kind require the \'date\' field to be populated if \'date \' is set to today. Otherwise, \'date\' must be left blank.",
        ],
    ],
    [
        'id' => '6',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '6-6', // 'relationship',
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' => [
                    [
                        'field' => 'kind.id',
                        'value' => ['6-2'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'relationship',
                        'value' => 'Accountant',
                        'operator' => 'eq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'relationship',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'relationship',
                'value' => '',
                'operator' => 'required',
            ],
            'error' => "Reference of this kind require the \'relationship\' field to be populated if \'relationship \' is set to Accountant. Otherwise, \'relationship\' must be left blank.",
        ],
    ],
    [
        'id' => '7',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '6-6', // 'relationship',
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' => [
                    [
                        'field' => 'kind.id',
                        'value' => ['6-3'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'relationship',
                        'value' => 'Business',
                        'operator' => 'eq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'relationship',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'relationship',
                'value' => '',
                'operator' => 'required',
            ],
            'error' => "Reference of this kind require the \'relationship\' field to be populated if \'relationship \' is set to Business. Otherwise, \'relationship\' must be left blank.",
        ],
    ],
    [
        'id' => '8',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-1', // business_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '9',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-1', // business_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:128',
        ],
    ],
    [
        'id' => '10',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-2', // email"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '11',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-2', // email"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '12',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-3', // is_business"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '13',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-3', // is_business"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '14',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '6-4', // phone"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '15',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-4', // phone"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '16',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-4', // phone"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '17',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-5', // date"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '18',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-6', // relationship"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '19',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-6', // relationship"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '20',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'ChildKindRequired',
        'data' => [],
    ],
    [
        'id' => '21',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-1', // business_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '22',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-2', // email
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '23',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-3', // is_business
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '24',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-4', // phone
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '25',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-5', // date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '26',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-6', // relationship
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '27',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-7', // name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '28',
        'resource' => $resource,
        'field_id' => '6-2', // 'email',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['6-2', '6-4'],
            ],
        ],
    ],
    [
        'id' => '29',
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
        'id' => '30',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-6', // relationship
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.relationships')),
        ],
    ],
    [
        'id' => '31',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-6', // relationship
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '32',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '6-5', // date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
];
