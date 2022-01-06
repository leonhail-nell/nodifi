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
        'id'        => '7',
        'resource'  => $resource,
        'active'    => '1',
        'strict'    => '1',
        'level'     => 'record',
        'validator' => 'PolymorphicAllowedAuxiliaryTypes',
        'data' => [
            'related' => [
                'relationship'  => 'aux-people',
                'resource' => 'people',
            ],
        ],
    ],
    [
        'id'        => '8',
        'resource'  => $resource,
        'active'    => '1',
        'strict'    => '1',
        'level'     => 'record',
        'validator' => 'PolymorphicAllowedAuxiliaryTypes',
        'data' => [
            'related' => [
                'relationship'  => 'aux-loans',
                'resource' => 'loans',
            ],
        ],
    ],
    [
        'id'        => '9',
        'resource'  => $resource,
        'active'    => '1',
        'strict'    => '1',
        'level'     => 'record',
        'validator' => 'PolymorphicAllowedAuxiliaryTypes',
        'data' => [
            'related' => [
                'relationship'  => 'aux-incomes',
                'resource' => 'incomes',
            ],
        ],
    ],
    [
        'id'        => '10',
        'resource'  => $resource,
        'active'    => '1',
        'strict'    => '1',
        'level'     => 'record',
        'validator' => 'PolymorphicAllowedAuxiliaryTypes',
        'data' => [
            "related" => [
                "relationship"  => "aux-expenses",
                "resource" => "expenses"
            ]
        ],
    ]
);
