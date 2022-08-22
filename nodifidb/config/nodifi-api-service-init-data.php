<?php

return [
    /*
    |--------------------------------------------------------------------------
    | CONFIG USE MAINLY FOR NODIFI INIT DATA SERVICE
    |--------------------------------------------------------------------------
    |
    */

    /*
     * FLOW GROUP MAP
     */
    'flow_group' => [
        // BID
        'b2b-consumer-personal-bid' => [
            'default' => 'b2b-consumer-personal-bid-5',
        ],

        'b2b-consumer-asset-bid' => [
            'default' => 'b2b-consumer-asset-bid-5',
        ],

        // B2C
        'b2c-commercial-individual-funding' => [
            'default' => 'b2c-commercial-individual-funding-4',
        ],

        'b2c-commercial-individual-asset' => [
            'default' => 'b2c-commercial-individual-asset-4',
        ],

        'b2c-commercial-funding' => [
            'default' => 'b2c-commercial-funding-4',
        ],

        'b2c-commercial-asset' => [
            'default' => 'b2c-commercial-asset-4',
        ],

        'b2c-consumer-personal' => [
            'default' => 'b2c-consumer-personal-4',
        ],

        'b2c-consumer-asset' => [
            'default' => 'b2c-consumer-asset-4',
        ],

        // B2B
        'b2b-commercial-individual-funding' => [
            'default' => 'b2b-commercial-individual-funding-5',
        ],

        'b2b-commercial-individual-asset' => [
            'default' => 'b2b-commercial-individual-asset-5',
        ],

        'b2b-commercial-funding' => [
            'default' => 'b2b-commercial-funding-5',
        ],

        'b2b-commercial-asset' => [
            'default' => 'b2b-commercial-asset-5',
        ],

        'b2b-consumer-personal' => [
            'default' => 'b2b-consumer-personal-5',
        ],

        'b2b-consumer-asset' => [
            'default' => 'b2b-consumer-asset-5',
        ],

        // LENDER SUBMISSION
        'lender-submission-now-finance' => [
            'default' => 'lender-submission-nowfinance-2',
            'asset'   => 'lender-submission-nowfinance-1',
            'non-borrowing-spouse'  => 'lender-submission-nowfinance-1',
        ],

        'lender-submission-society-one' => [
            'default' => 'lender-submission-societyone-1',
            'medezi' => 'lender-submission-societyone-2',
        ],

        'lender-submission-plenti' => [
            'default' => 'lender-submission-plenti-1',
            'medezi' => 'lender-submission-plenti-2',
        ],
    ],

    /*
     * TERM GROUP MAP
     */
    'term_group' => [

        'plenti' => [
            'default' => 'plenti-asset-submission',
        ],

        'now-finance' => [
            'default'    => 'now-pl-submission-individual',
            'individual' => 'now-pl-submission-individual',
            'joint'      => 'now-pl-submission-joint',
        ],

        'society-one' => [
            'default' => 'society-pl-submission',
        ],
    ],

];
