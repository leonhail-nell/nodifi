<?php

$resource = 'assister-submissions';

return [
    [
        'id' => '1',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '57-1', // active
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '2',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '57-1', // active
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '3',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '57-1', // active
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:1,0',
        ],
    ],
    [
        'id' => '4',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '57-2', // external_reference
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '5',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '57-2', // external_reference
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '6',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '57-3', // external_data
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '7',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '57-3', // external_data
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'array',
        ],
    ],
    [
        'id' => '8',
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
        'id' => '9',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'record',
        'validator' => 'RelatedRequired',
        'data' => [
            'related' => [
                'relationship' => 'assister',
                'min' => 1,
                'max' => 1,
            ],
        ],
    ],
];
