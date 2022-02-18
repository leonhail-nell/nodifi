<?php

return [
    /*
    |--------------------------------------------------------------------------
    | CONFIG USE MAINLY FOR NODIFI INIT DATA SERVICE
    |--------------------------------------------------------------------------
    |
    */
    'response_format' => [
        // -- init flow format
       'init-flow' => [
            'data' => [
                'type' => 'init-flow',
                'output' => [
                    'application' => null,
                    'flow'        => null,
                    'term-group'  => null
                ]
            ]
        ],
        // -- default format
        'default' => [
            'data' => [
                'id'            => null,
                'attributes'    => null,
                'relationships' => null,
                'included'      => null
            ]
        ],
        // default error format
        'error' => [
            'message' => 'message'
        ]
    ]

];

