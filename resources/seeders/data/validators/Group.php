<?php

$resource = 'groups';

return [
    [
        'id' => '1',
        'resource' => $resource,
        'active' => 0,
        'strict' => '1',
        'level' => 'record',
        'value' => null,
        'name' => null,
        'validator' => 'RelatedRequired',
        'data' => [
            'related' => [
                'relationship' => 'organisation',
                'min' => 1,
                'max' => 1,
            ],
        ],
    ],
    [
        'id' => '2',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '21-1', // name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '3',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '21-1',
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '4',
        'resource' => "{$resource}",
        'active' => 0,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '21-2',
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '5',
        'resource' => "{$resource}",
        'active' => 0,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '21-2', // slug
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '6',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '21-2',
        'validator' => 'CommonStrictRules',
        'data' => [
            'validation' => 'uniqueSlug',
        ],
    ],
    [
        'id' => '7',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '21-3', // group_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '8',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '21-3', // group_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '9',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '21-3', // group_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.group_types')),
        ],
    ],
];
