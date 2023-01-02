<?php

use App\Nodifi\Enum\Values\LenderSubmissionStatus;

$resource = 'lender-submissions';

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
        'level' => 'record',
        'value' => null,
        'name' => null,
        'validator' => 'RelatedRequired',
        'data' => [
            'related' => [
                'relationship' => 'lender',
                'min' => 1,
                'max' => 1,
            ],
        ],
    ],
    [
        'id' => '3',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '60-1', // other_lender_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '4',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '60-2', // active
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '5',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '60-2', // active
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '6',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '60-2', // active
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:1,0',
        ],
    ],
    [
        'id' => '7',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '60-3', // external_reference
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '8',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '60-4', // external_data
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '9',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '60-4', // external_data
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'array',
        ],
    ],
    [
        'id' => '10',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '60-5', // status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '11',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '60-5', // status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '12',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '60-5', // status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', LenderSubmissionStatus::toValues()),
        ],
    ],
    [
        'id' => '13',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '60-6', // lender_quote_algorithm_slug
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '14',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '60-6', // lender_quote_algorithm_slug
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '15',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '60-6', // lender_quote_algorithm_slug
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'exists:lender_quote_algorithms,slug',
        ],
    ],
];
