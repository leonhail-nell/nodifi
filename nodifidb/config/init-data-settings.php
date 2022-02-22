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
       'init_flow' => [
            'type' => 'init-flow',
            'output' => [
                'application' => null,
                'flow'        => null,
                'term-group'  => null,
                'box'         => null
            ]
        ],

        // -- application
       'init_flow' => [
        'type' => 'init-flow',
        'output' => [
            'application' => null,
            'flow'        => null,
            'term-group'  => null,
            'box'         => null
            ]
        ],
        
        // -- standard format
        'standard' => [
            'data' => [
                'id'            => null,
                'attributes'    => null,
                'relationships' => null,
                'included'      => null
            ]
        ],
        // default error format
        'error' => [
            'message' => null
        ]
    ],


    /**
     * FLOW GROUP MAP
     */
    'flow_group' => [

        'b2b-consumer-asset' => [
            'default' => 'b2b-consumer-asset-5'
        ],

        'b2b-consumer-personal' => [
            'default' => 'b2b-consumer-personal-7'
        ],
        
        'lender-submission-now-finance' => [
            'default' => 'lender-submission-now-finance-2',
            'asset'   => 'lender-submission-now-finance-11'
        ],
         
        'lender-submission-society-one-3' => [
            'default' => 'lender-submission-society-one-4',
            'asset'   => 'lender-submission-society-one-3'
        ],
    ]

];

