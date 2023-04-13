<?php

$resource = 'bids';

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
        'level' => 'field',
        'field_id' => '38-1', // tmd_client_fit
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '3',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '38-1', // tmd_client_fit
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '4',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '38-1', // tmd_client_fit
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.boolean')),
        ],
    ],
    [
        'id' => '5',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '38-2', // tmd_client_recommendation_reason
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '6',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '38-2', // tmd_client_recommendation_reason
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '7',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '38-2', // tmd_client_recommendation_reason
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.tmd_client_recommendation_reasons')),
        ],
    ],
    [
        'id' => '8',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '38-3', // tmd_client_recommendation_reason_other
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
        'field_id' => '38-3', // tmd_client_recommendation_reason_other
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
];
