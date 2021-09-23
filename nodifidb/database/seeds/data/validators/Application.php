<?php

$resource = 'applications';

return array(
    [
        'id' => '1',
        'resource' => $resource,
        "active" => 1,
        'strict' => '1',
        'level' => 'record',
        'value' => null,
        'name' => null,
        'validator' => 'RelatedRequired',
        'data' => [
            'related' => [
                'relationship' => 'group',
                'min' => 1,
                'max' => 1
            ]
        ]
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
            'validation' => 'validateGroup',
        ],
    ],
);