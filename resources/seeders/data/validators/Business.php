<?php

use App\Rules\Abn;
use App\Rules\Acn;

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */
$resource = 'businesses';

return [
    [
        'id' => '1',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => ['kinds' => ['5-3']],
            'related' => [
                'relationship' => 'childParts',
                'min' => 1,
                'max' => null,
                'kinds' => ['3-7'],
            ],
        ],
    ],
    [
        'id' => '2',
        'resource' => $resource,
        'field_id' => '5-1', // business_legal_name',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['5-2', '5-3', '5-4'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '3',
        'resource' => $resource,
        'field_id' => '5-2', // abn_number',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['5-3', '5-4'],
                'optional' => ['5-2'],
            ],
        ],
    ],
    [
        'id' => '4',
        'resource' => $resource,
        'field_id' => '5-6', // nature_of_business',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['5-2', '5-3', '5-4'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '5',
        'resource' => $resource,
        'field_id' => '5-7', // date_registered_abn',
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
                        'value' => ['5-2'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'abn_number',
                        'value' => '0',
                        'operator' => 'neq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'date_registered_abn',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'date_registered_abn',
                'value' => '',
                'operator' => 'required',
            ],
            'error' => "Business of this kind require the 'date_registered_abn' field to be populated if 'abn_number' is set to 'null'. ".
                "Otherwise, 'date_registered_abn' must be left blank.",
        ],
    ],
    [
        'id' => '6',
        'resource' => $resource,
        'field_id' => '5-8', // date_registered_gst',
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
                        'value' => ['5-2', '5-3', '5-4'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'gst_registered',
                        'value' => '1',
                        'operator' => 'eq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'date_registered_gst',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'date_registered_gst',
                'value' => '',
                'operator' => 'required',
            ],
            'error' => "Business of this kind require the 'date_registered_gst' field to be populated if 'gst_registered ' is set to 'null'. ".
                "Otherwise, 'date_registered_gst' must be left blank.",
        ],
    ],
    [
        'id' => '7',
        'resource' => $resource,
        'field_id' => '5-3', // acn_number',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['5-2'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '8',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '5-1', // business_legal_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '9',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-1', // business_legal_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '10',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-1', // business_legal_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '11',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-2', // abn_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '12',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-2', // abn_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:30',
        ],
    ],
    [
        'id' => '13',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-3', // acn_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '14',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-3', // acn_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:30',
        ],
    ],
    [
        'id' => '15',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-4', // business_phone_number"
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
        'field_id' => '5-4', // business_phone_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '17',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-5', // registered_business_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '18',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-5', // registered_business_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '19',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '5-6', // nature_of_business"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '20',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-6', // nature_of_business"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '21',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-6', // nature_of_business"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:80',
        ],
    ],
    [
        'id' => '22',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-7', // date_registered_abn"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '23',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-8', // date_registered_gst"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '24',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-9', // gst_registered"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '25',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-9', // gst_registered"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '26',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-10', // deposit_available"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '27',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-10', // deposit_available"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '28',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-11', // last_tax_return_available"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '29',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-11', // last_tax_return_available"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '30',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-12', // cash_flow_forecast_available"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '31',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-12', // cash_flow_forecast_available"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '32',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'ChildKindRequired',
        'data' => [],
    ],
    [
        'id' => '33',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-1', // business_legal_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '34',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-2', // abn_number
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '35',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-3', // acn_number
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '36',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-4', // business_phone_number
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '37',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-5', // registered_business_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '38',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-6', // nature_of_business
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '39',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-7', // date_registered_abn
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '40',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-8', // date_registered_gst
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '41',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-9', // gst_registered
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '42',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-10', // deposit_available
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '43',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-11', // last_tax_return_available
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '44',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-12', // cash_flow_forecast_available
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '45',
        'resource' => $resource,
        'field_id' => '5-4', // business_phone_number',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['5-2', '5-3', '5-4'],
            ],
        ],
    ],
    [
        'id' => '46',
        'resource' => $resource,
        'field_id' => '5-5', // registered_business_name',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['5-2', '5-3', '5-4'],
            ],
        ],
    ],
    [
        'id' => '47',
        'resource' => $resource,
        'field_id' => '5-9', // gst_registered',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['5-2', '5-3', '5-4'],
            ],
        ],
    ],
    [
        'id' => '48',
        'resource' => $resource,
        'field_id' => '5-10', // deposit_available',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['5-2', '5-3', '5-4'],
            ],
        ],
    ],
    [
        'id' => '49',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-10', // deposit_available
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '50',
        'resource' => $resource,
        'field_id' => '5-11', // last_tax_return_available',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['5-2', '5-3', '5-4'],
            ],
        ],
    ],
    [
        'id' => '51',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-11', // last_tax_return_available
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '52',
        'resource' => $resource,
        'active' => 1,
        'field_id' => '5-12', // cash_flow_forecast_available',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['5-2', '5-3', '5-4'],
            ],
        ],
    ],
    [
        'id' => '53',
        'resource' => $resource,
        'active' => 1,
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
        'id' => '54',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'active' => 1,
        'level' => 'field',
        'field_id' => '5-10', // deposit_available
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.boolean')),
        ],
    ],
    [
        'id' => '55',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-11', // last_tax_return_available
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.boolean')),
        ],
    ],
    [
        'id' => '56',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-12', // cash_flow_forecast_available
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.boolean')),
        ],
    ],
    [
        'id' => '57',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-12', // cash_flow_forecast_available
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '58',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-7', // date_registered_abn
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '59',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '5-8', // date_registered_gst
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '60',
        'resource' => $resource,
        'field_id' => '5-2', // abn_number',
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'validator' => 'Rule',
        'data' => [
            'rule' => [Abn::class],
        ],
    ],
    [
        'id' => '61',
        'resource' => $resource,
        'field_id' => '5-2', // previous_abn',
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '62',
        'resource' => $resource,
        'field_id' => '5-2', // previous_abn',
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:30',
        ],
    ],
    [
        'id' => '63',
        'resource' => $resource,
        'field_id' => '5-2', // previous_abn',
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '64',
        'resource' => $resource,
        'field_id' => '5-2', // previous_abn',
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'validator' => 'Rule',
        'data' => [
            'rule' => [Abn::class],
        ],
    ],
    [
        'id' => '65',
        'resource' => $resource,
        'field_id' => '5-3', // acn_number',
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'validator' => 'Rule',
        'data' => [
            'rule' => [Acn::class],
        ],
    ],
];
