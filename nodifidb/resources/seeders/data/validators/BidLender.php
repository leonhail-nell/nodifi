<?php

namespace Database\Seeders\Data\Validators;

use App\Nodifi\Enum\Values\PaymentTerm;
use App\Rules\AcceptedEnum;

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
    [
        'id' => '2',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '39-22', // payment_terms
        'validator' => 'Rule',
        'data' => [
            'rule' => [AcceptedEnum::class, PaymentTerm::class],
        ],
    ],
    [
        'id' => '3',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '39-22', // payment_terms
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
];
