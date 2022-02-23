<?php

return [
    /*
    |--------------------------------------------------------------------------
    | CONFIG USE MAINLY FOR NODIFI INIT DATA SERVICE
    |--------------------------------------------------------------------------
    |
    */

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
    ],

    
    /**
     * TERM GROUP MAP
     */
    'term_group' => [

        'plenti' => [
            'individual' => 'plenti-asset-submission'
        ],

        'now-finance' => [
            'individual' => 'now-pl-submission-individual',
            'joint'   => 'now-pl-submission-joint'
        ],

        'society-one' => [
            'individual' => 'society-submission'
        ]
    ]

];

