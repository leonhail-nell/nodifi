<?php

$resource = 'applications';

return [
    [
        'id' => '1',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'record',
        'value' => null,
        'name' => null,
        'validator' => 'RelatedRequired',
        'data' => [
            'related' => [
                'relationship' => 'group',
                'min' => 1,
                'max' => 1,
            ],
        ],
    ],
    [
        'id'        => '2',
        'resource'  => $resource,
        'active'    => '1',
        'strict'    => '1',
        'level'     => 'record',
        'validator' => 'ApplicationStrictRules',
        'data' => [
            'validation' => 'validateOwner',
        ],
    ],
    [
        'id'        => '3',
        'resource'  => $resource,
        'active'    => '1',
        'strict'    => '1',
        'level'     => 'record',
        'validator' => 'ApplicationStrictRules',
        'data' => [
            'validation' => 'validateUsers',
        ],
    ],
    [
        'id'        => '4',
        'resource'  => $resource,
        'active'    => '1',
        'strict'    => '1',
        'level'     => 'record',
        'validator' => 'ApplicationStrictRules',
        'data' => [
            'validation' => 'relatableGroup',
        ],
    ],
    [
        'id'        => '5',
        'resource'  => $resource,
        'active'    => '1',
        'strict'    => '1',
        'level'     => 'record',
        'validator' => 'ApplicationStrictRules',
        'data' => [
            'validation' => 'groupCannotChange',
        ],
    ],
    [
        'id'        => '6',
        'resource'  => $resource,
        'active'    => '1',
        'strict'    => '1',
        'level'     => 'record',
        'validator' => 'ApplicationStrictRules',
        'data' => [
            'validation' => 'canGroupOwnApps',
        ],
    ],
    [
        'id' => '7',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '1-1', // status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.application_statuses')),
        ],
    ],
    [
        'id' => '8',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '1-1', // status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '9',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '1-2', // stage
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '10',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '1-2', // stage
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.application_stages')),
        ],
    ],
    [
        'id' => '11',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '1-3', // target
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '12',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '1-3', // target
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.application_targets')),
        ],
    ],
];
