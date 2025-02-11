<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */
$resource = 'purchases';

return [
    [
        'id' => '1',
        'resource' => $resource,
        'field_id' => '9-1', // 'purchase_price',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '9-2',  '9-4',  '9-5',  '9-6',  '9-7',  '9-8',
                    '9-9',  '9-10', '9-11', '9-12', '9-13', '9-14',
                    '9-16', '9-17', '9-18', '9-19', '9-20', '9-22',
                    '9-24', '9-28', '9-29', '9-30', '9-32', '9-33',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '2',
        'resource' => $resource,
        'field_id' => '9-4', // 'trade_in_description',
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
                            '9-2',  '9-4',  '9-5',  '9-6',  '9-7',  '9-8',
                            '9-9',  '9-10', '9-11', '9-12', '9-13', '9-14',
                            '9-16', '9-17', '9-18', '9-19', '9-20', '9-22',
                            '9-24', '9-28', '9-29', '9-30', '9-32', '9-33',
                        ],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'trade_in_amount',
                        'value' => '0',
                        'operator' => 'gt',
                    ],
                ],
            ],
            'else' => [
                'field' => 'trade_in_description',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'trade_in_description',
                'value' => '',
                'operator' => 'required',
            ],
            'error' => "Purchase of this kind require the 'trade_in_description' field to be populated if 'trade_in_amount ' is greater than '0'. ".
                "Otherwise, 'trade_in_description' must be left blank.",
        ],
    ],
    [
        'id' => '3',
        'resource' => $resource,
        'field_id' => '9-6', // 'payout_to',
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
                            '9-2',  '9-4',  '9-5',  '9-6',  '9-7',  '9-8',
                            '9-9',  '9-10', '9-11', '9-12', '9-13', '9-14',
                            '9-16', '9-17', '9-18', '9-19', '9-20', '9-22',
                            '9-24', '9-28', '9-29', '9-30', '9-32', '9-33',
                        ],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'payout_amount',
                        'value' => '0',
                        'operator' => 'gt',
                    ],
                ],
            ],
            'else' => [
                'field' => 'payout_to',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'payout_to',
                'value' => '',
                'operator' => 'required',
            ],
            'error' => "Reference of this kind require the 'payout_to' field to be populated if 'payout_amount ' is set to 'null'. ".
                "Otherwise, 'payout_to' must be left blank.",
        ],
    ],
    [
        'id' => '4',
        'resource' => $resource,
        'field_id' => '9-9', // 'condition',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '9-2',  '9-4',  '9-5',  '9-6',  '9-7',  '9-8',
                    '9-9',  '9-10', '9-11', '9-12', '9-13', '9-14',
                    '9-16', '9-17', '9-18', '9-19', '9-20', '9-22',
                    '9-24', '9-28', '9-29', '9-30', '9-32', '9-33',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '5',
        'resource' => $resource,
        'field_id' => '9-10', // 'year_of_manufacture',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '9-2',  '9-4',  '9-5',  '9-6',  '9-7',  '9-8',
                    '9-9',  '9-10', '9-11', '9-12', '9-13', '9-14',
                    '9-16', '9-17', '9-18', '9-19', '9-20', '9-22',
                    '9-24', '9-28', '9-29', '9-30', '9-32', '9-33',
                ],
                'optional' => ['9-26', '9-27', '9-31'],
            ],
        ],
    ],
    [
        'id' => '6',
        'resource' => $resource,
        'field_id' => '9-11', // 'make',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '9-2',  '9-4',  '9-5',  '9-6',  '9-7',  '9-8',
                    '9-9',  '9-10', '9-11', '9-12', '9-13', '9-14',
                    '9-16', '9-17', '9-18', '9-19', '9-20', '9-22',
                    '9-24', '9-28', '9-29', '9-30', '9-32', '9-33',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '7',
        'resource' => $resource,
        'field_id' => '9-12', // 'model',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '9-2',  '9-4',  '9-5',  '9-6',  '9-7',  '9-8',
                    '9-9',  '9-10', '9-11', '9-12', '9-13', '9-14',
                    '9-16', '9-17', '9-18', '9-19', '9-20', '9-22',
                    '9-24', '9-28', '9-29', '9-30', '9-32', '9-33',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '8',
        'resource' => $resource,
        'field_id' => '9-8', // 'description',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['9-31'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '9',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-1', // purchase_price"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '10',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-2', // cash_deposit"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '11',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-3', // trade_in_amount"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '12',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-4', // trade_in_description"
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
        'field_id' => '9-4', // trade_in_description"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '14',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-5', // payout_amount"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '15',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-6', // payout_to"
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
        'field_id' => '9-6', // payout_to"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:50',
        ],
    ],
    [
        'id' => '17',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-7', // required_loan_amount"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '18',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-8', // description"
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
        'field_id' => '9-8', // description"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '20',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-9', // condition"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '21',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-9', // condition"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '22',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-10', // year_of_manufacture"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '23',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-11', // make"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '24',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-11', // make"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '25',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-12', // model"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '26',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-12', // model"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '27',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-13', // variant"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '28',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-13', // variant"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:128',
        ],
    ],
    [
        'id' => '29',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-14', // vin"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '30',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-14', // vin"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:17',
        ],
    ],
    [
        'id' => '31',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-15', // hin"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '32',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-15', // hin"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:14',
        ],
    ],
    [
        'id' => '33',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-16', // serial_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '34',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-16', // serial_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:50',
        ],
    ],
    [
        'id' => '35',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-17', // engine_number"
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
        'field_id' => '9-17', // engine_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:50',
        ],
    ],
    [
        'id' => '37',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-18', // registration_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '38',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-18', // registration_number"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '39',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-19', // registration_state"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '40',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-19', // registration_state"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '41',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-20', // nvic"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '42',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-20', // nvic"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '43',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-21', // transmission"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '44',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-21', // transmission"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:15',
        ],
    ],
    [
        'id' => '45',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-22', // fuel_type"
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
        'field_id' => '9-22', // fuel_type"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:100',
        ],
    ],
    [
        'id' => '47',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-23', // body_type"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '48',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-23', // body_type"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:30',
        ],
    ],
    [
        'id' => '49',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-24', // colour"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '50',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-24', // colour"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:100',
        ],
    ],
    [
        'id' => '51',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-25', // odometer"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '52',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-26', // hours"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '53',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'ChildKindRequired',
        'data' => [],
    ],
    [
        'id' => '54',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-1', // purchase_price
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
        'field_id' => '9-2', // cash_deposit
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
        'field_id' => '9-3', // trade_in_amount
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
        'field_id' => '9-4', // trade_in_description
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '58',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-5', // payout_amount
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
        'field_id' => '9-6', // payout_to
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
        'field_id' => '9-7', // required_loan_amount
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
        'field_id' => '9-8', // description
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
        'field_id' => '9-9', // condition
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
        'field_id' => '9-10', // year_of_manufacture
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
        'field_id' => '9-11', // make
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
        'field_id' => '9-12', // model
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
        'field_id' => '9-13', // variant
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
        'field_id' => '9-14', // vin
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
        'field_id' => '9-15', // hin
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
        'field_id' => '9-16', // serial_number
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
        'field_id' => '9-17', // engine_number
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
        'field_id' => '9-18', // registration_number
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
        'field_id' => '9-19', // registration_state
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
        'field_id' => '9-20', // nvic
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
        'field_id' => '9-21', // transmission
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
        'field_id' => '9-22', // fuel_type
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
        'field_id' => '9-23', // body_type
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
        'field_id' => '9-24', // colour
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
        'field_id' => '9-25', // odometer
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
        'field_id' => '9-26', // hours
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '80',
        'resource' => $resource,
        'field_id' => '9-2', // 'cash_deposit',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => [
                    '9-2',  '9-4',  '9-5',  '9-6',  '9-7',  '9-8',
                    '9-9',  '9-10', '9-11', '9-12', '9-13', '9-14',
                    '9-16', '9-17', '9-18', '9-19', '9-20', '9-22',
                    '9-24', '9-28', '9-29', '9-30', '9-32', '9-33',
                ],
            ],
        ],
    ],
    [
        'id' => '81',
        'resource' => $resource,
        'field_id' => '9-3', // 'trade_in_amount',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => [
                    '9-2',  '9-4',  '9-5',  '9-6',  '9-7',  '9-8',
                    '9-9',  '9-10', '9-11', '9-12', '9-13', '9-14',
                    '9-16', '9-17', '9-18', '9-19', '9-20', '9-22',
                    '9-24', '9-28', '9-29', '9-30', '9-32', '9-33',
                ],
            ],
        ],
    ],
    [
        'id' => '82',
        'resource' => $resource,
        'field_id' => '9-5', // 'payout_amount',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => [
                    '9-2',  '9-4',  '9-5',  '9-6',  '9-7',  '9-8',
                    '9-9',  '9-10', '9-11', '9-12', '9-13', '9-14',
                    '9-16', '9-17', '9-18', '9-19', '9-20', '9-22',
                    '9-24', '9-28', '9-29', '9-30', '9-32', '9-33',
                ],
            ],
        ],
    ],
    [
        'id' => '83',
        'resource' => $resource,
        'field_id' => '9-13', // 'variant',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => [
                    '9-2',  '9-4',  '9-5',  '9-6',  '9-7',  '9-8',
                    '9-9',  '9-10', '9-11', '9-12', '9-13', '9-14',
                    '9-16', '9-17', '9-18', '9-19', '9-20', '9-22',
                    '9-24', '9-28', '9-29', '9-30', '9-32', '9-33',
                ],
            ],
        ],
    ],
    [
        'id' => '84',
        'resource' => $resource,
        'field_id' => '9-14', // 'vin',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => [
                    '9-2',  '9-6',  '9-7',  '9-8', '9-10',
                    '9-12', '9-13', '9-14', '9-16', '9-17',
                    '9-18', '9-19', '9-20', '9-22', '9-24',
                    '9-28', '9-29', '9-30', '9-32', '9-33',
                ],
            ],
        ],
    ],
    [
        'id' => '85',
        'resource' => $resource,
        'field_id' => '9-15', // 'hin',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => [
                    '9-4',  '9-5', '9-9', '9-16', '9-17',
                    '9-18', '9-19', '9-20', '9-22', '9-24',
                    '9-28', '9-29', '9-30', '9-32', '9-33',
                ],
            ],
        ],
    ],
    [
        'id' => '86',
        'resource' => $resource,
        'field_id' => '9-16', // 'serial_number',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => [
                    '9-22', '9-24', '9-28',
                    '9-29', '9-30', '9-32', '9-33',
                ],
            ],
        ],
    ],
    [
        'id' => '87',
        'resource' => $resource,
        'field_id' => '9-17', // 'engine_number',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => [
                    '9-2',  '9-4',  '9-5', '9-9',  '9-11',
                    '9-12', '9-13', '9-14', '9-16', '9-17',
                    '9-18', '9-19', '9-22', '9-24',
                ],
            ],
        ],
    ],
    [
        'id' => '88',
        'resource' => $resource,
        'field_id' => '9-18', // 'registration_number',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => [
                    '9-2',  '9-4',  '9-5',  '9-6',  '9-7',  '9-8',
                    '9-9',  '9-10', '9-12', '9-13',
                    '9-16', '9-17', '9-18', '9-19', '9-20',
                ],
            ],
        ],
    ],
    [
        'id' => '89',
        'resource' => $resource,
        'field_id' => '9-19', // 'registration_state',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => [
                    '9-2',  '9-4',  '9-5',  '9-6',  '9-7',  '9-8',
                    '9-9',  '9-10', '9-12', '9-13',
                    '9-16', '9-17', '9-18', '9-19', '9-20',
                ],
            ],
        ],
    ],
    [
        'id' => '90',
        'resource' => $resource,
        'field_id' => '9-20', // 'nvic',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['9-2'],
            ],
        ],
    ],
    [
        'id' => '91',
        'resource' => $resource,
        'field_id' => '9-21', // 'transmission',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => [
                    '9-2',  '9-13',
                    '9-16', '9-18', '9-19',
                ],
            ],
        ],
    ],
    [
        'id' => '92',
        'resource' => $resource,
        'field_id' => '9-22', // 'fuel_type',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['9-2'],
            ],
        ],
    ],
    [
        'id' => '93',
        'resource' => $resource,
        'field_id' => '9-23', // 'body_type',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['9-2'],
            ],
        ],
    ],
    [
        'id' => '94',
        'resource' => $resource,
        'field_id' => '9-24', // 'colour',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => [
                    '9-2',  '9-4',  '9-5',  '9-6',  '9-7',
                    '9-9',  '9-12', '9-13',
                    '9-16', '9-17', '9-18', '9-19', '9-20', '9-22',
                    '9-24',
                ],
            ],
        ],
    ],
    [
        'id' => '95',
        'resource' => $resource,
        'field_id' => '9-25', // 'odometer',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => [
                    '9-2', '9-12', '9-13',
                    '9-16', '9-17', '9-18', '9-19', '9-20',
                ],
            ],
        ],
    ],
    [
        'id' => '96',
        'resource' => $resource,
        'field_id' => '9-26', // 'hours',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => [
                    '9-4',  '9-5',  '9-6',  '9-7',
                    '9-9', '9-22',
                    '9-24',
                ],
            ],
        ],
    ],
    [
        'id' => '97',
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
        'id' => '98',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-9', // condition
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.conditions')),
        ],
    ],
    [
        'id' => '99',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-19', // registration_state
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.states')),
        ],
    ],
    [
        'id' => '100',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-9', // condition
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '101',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-19', // registration_state
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '102',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-27', // vendor_known
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.boolean')),
        ],
    ],
    [
        'id' => '103',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-27', // vendor_known
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '104',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-27', // vendor_known
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '105',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-28', // vendor_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '106',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-28', // vendor_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '107',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-29', // vendor_phone
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '108',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-29', // vendor_phone
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '109',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-29', // vendor_phone
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '110',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-28', // vendor_name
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
        'field_id' => '9-30', // purchase_known
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.boolean')),
        ],
    ],
    [
        'id' => '112',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-30', // purchase_known
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '113',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-30', // purchase_known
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
        'field_id' => '9-31', // build_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '115',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-31', // build_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '116',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-32', // compliance_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '117',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-32', // compliance_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '118',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-32', // compliance_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '119',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-31', // build_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '120',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-33', // vendor_email
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '121',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-33', // vendor_email
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '122',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-33', // vendor_email
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'email',
        ],
    ],
    [
        'id' => '123',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-34', // trade_low
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '124',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-34', // trade_low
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
        'field_id' => '9-35', // trade_value
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '126',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-35', // trade_value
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
        'field_id' => '9-36', // retail_value
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '128',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-36', // retail_value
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
        'field_id' => '9-37', // vehicle_rrp
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '130',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '9-37', // vehicle_rrp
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
        'field_id' => '9-38', // dealer_retail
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
        'field_id' => '9-38', // dealer_retail
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
];
