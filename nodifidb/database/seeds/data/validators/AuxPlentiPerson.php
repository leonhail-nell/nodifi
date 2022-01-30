<?php

$resource = 'aux-plenti-people';

return [
    [
        'id' => '1',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '52-1', // residency
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '2',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '52-1', // residency
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.lenders.plenti.residency')),
        ],
    ],
    [
        'id' => '3',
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
        'id' => '4',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'record',
        'validator' => 'RelatedRequired',
        'data' => [
            'related' => [
                'relationship' => 'person',
                'min' => 1,
                'max' => 1,
            ],
        ],
    ],
];
