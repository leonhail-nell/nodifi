<?php

$resource = 'bid-lenders';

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
                'relationship' => 'bid',
                'min' => 1,
                'max' => 1,
            ],
        ],
    ],
];
