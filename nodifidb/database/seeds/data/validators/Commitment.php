<?php

$resource = 'commitments';

return [
    [
        'id' => '1',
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
        'id' => '2',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'record',
        'validator' => 'RelatedRequired',
        'data' => [
            'related' => [
                'relationship' => 'terms',
                'min' => 1,
                'max' => null,
            ],
        ],
    ],
    [
        'id' => '3',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'record',
        'validator' => 'ReadOnlyRelationship',
        'data' => [
            'relationship' => 'committer',
        ],
    ],
    [
        'id' => '4',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'record',
        'validator' => 'CanRelateRecord',
        'data' => [
            'related' => [
                'relationship' => 'committed-users',
                'type' => 'users',
            ],
        ],
    ],
];
