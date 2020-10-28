<?php

$resource = 'applications';

return array(
    [
        'id' => '1',
        'resource' => $resource,
        "active" => 1,
        'strict' => '1',
        'level' => 'record',
        'value' => null,
        'name' => null,
        'validator' => 'RelatedRequired',
        'data' => [
            'related' => [
                'relationship' => 'group',
                'min' => 1,
                'max' => 1
            ]
        ]
    ],
);