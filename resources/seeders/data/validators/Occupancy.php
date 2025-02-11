<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */
$resource = 'occupancies';

return [
    [
        'id' => '1',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'address_required',
        'validator' => 'RelatedRequired',
        'data' => [
            'related' => [
                'relationship' => 'address',
                'min' => 1,
                'max' => 1,
            ],
        ],
    ],
    [
        'id' => '2',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-1', // start_date"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '3',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-2', // end_date"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '4',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-3', // residential_situation"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '5',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-3', // residential_situation"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.residential_situations')),
        ],
    ],
    [
        'id' => '6',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-4', // occupancy_situation"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '7',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-4', // occupancy_situation"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '8',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-1', // start_date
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
        'field_id' => '7-2', // end_date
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
        'field_id' => '7-3', // residential_situation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '11',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-4', // occupancy_situation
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
        'field_id' => '7-5', // estimated_term_in_months
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '13',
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
        'id' => '14',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-6', // residential_category
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '15',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-6', // residential_category
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.residential_categories')),
        ],
    ],
    [
        'id' => '16',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-6', // residential_category
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '17',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-1', // start_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '18',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-2', // end_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '19',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-4', // occupancy_situation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.occupancy_situations')),
        ],
    ],
    [
        'id' => '20',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-7', // lender_pepper_is_mailing_residential
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '21',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-7', // lender_pepper_is_mailing_residential
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '22',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '7-7', // lender_pepper_is_mailing_residential
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:1,0',
        ],
    ],
];
