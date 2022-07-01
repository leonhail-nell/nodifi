<?php

$resource = 'assisters';

return [
    [
        'id' => '1',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '56-1', // name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '2',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '56-1',
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '3',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '56-2', // slug
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '4',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '56-2',
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '5',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '56-2',
        'validator' => 'CommonStrictRules',
        'data' => [
            'validation' => 'uniqueSlug',
        ],
    ],
];
