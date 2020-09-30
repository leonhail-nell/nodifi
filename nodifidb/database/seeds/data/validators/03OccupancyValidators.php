<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

$resource = 'occupancies';

return array(
    [
        'id' => '1',
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'address_required',
        'validator' => 'RelatedRequired',
        'data' => [
            'related' => [
                'relationship' => 'address',
                'min' => 1,
                'max' => 1
            ]
        ]
    ]
);