<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

use App\Nodifi\Enum\Values\LeadType;
use App\Rules\AcceptedEnum;

$resource = 'leads';

return [
    [
        'id' => '1',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '41-1', // application_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.application_types')),
        ],
    ],
    [
        'id' => '2',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '41-1', // application_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable|sometimes', // * sometimes won't work without the field being nullable
        ],
    ],
    [
        'id' => '3',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '41-2', // form
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.forms')),
        ],
    ],
    [
        'id' => '4',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '41-2', // form
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable|sometimes', // * sometimes won't work without the field being nullable
        ],
    ],
    [
        'id' => '5',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '41-12', // loan_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.loan_types')),
        ],
    ],
    [
        'id' => '6',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '41-12', // loan_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable|sometimes', // * sometimes won't work without the field being nullable
        ],
    ],
    [
        'id' => '7',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '41-14', // business_1_gst_registered
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.boolean')),
        ],
    ],
    [
        'id' => '8',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '41-14', // business_1_gst_registered
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable|sometimes', // * sometimes won't work without the field being nullable
        ],
    ],
    [
        'id' => '9',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '41-34', // financials_available
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '10',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '41-34', // financials_available
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '11',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '41-36', // lead_type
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
        'field_id' => '41-36', // lead_type
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, LeadType::class],
        ],
    ],
];
