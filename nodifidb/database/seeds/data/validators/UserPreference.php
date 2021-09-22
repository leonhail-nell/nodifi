<?php

use App\Http\Helpers\JsonApi\Resources;

$resource = 'user-preferences';

return array(
    [
        'id' => '1',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'record',
        'validator' => 'UserPreferenceStrictRules',
        'data' => [
            'validation' => 'canRelateGroup',
        ],
    ],
);