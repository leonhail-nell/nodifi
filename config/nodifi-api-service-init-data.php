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
            'default' => 'b2b-consumer-personal-bid-8',
        ],

        'b2b-consumer-asset-bid' => [
            'default' => 'b2b-consumer-asset-bid-8',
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
            'medezi' => 'b2c-consumer-personal-5',
        ],

        'b2c-consumer-personal-people' => [
            'medezi' => 'b2c-consumer-personal-5-people-1',
        ],

        'b2c-consumer-personal-finances' => [
            'medezi' => 'b2c-consumer-personal-5-finances-1',
        ],

        'b2c-consumer-asset' => [
            'default' => 'b2c-consumer-asset-4',
            'medezi' => 'b2c-consumer-asset-5',
        ],

        'b2c-consumer-asset-people' => [
            'medezi' => 'b2c-consumer-asset-5-people-1',
        ],

        'b2c-consumer-asset-5-people-1' => [
            'medezi' => 'b2c-consumer-asset-5-people-1',
        ],

        'b2c-consumer-asset-5' => [
            'medezi' => 'b2c-consumer-asset-5',
        ],

        'b2c-consumer-asset-6' => [
            'default' => 'b2c-consumer-asset-6',
        ],

        'b2c-consumer-1' => [
            'default' => 'b2c-consumer-1',
        ],

        'b2c-consumer-1-people-1' => [
            'default' => 'b2c-consumer-1-people-1',
        ],

        'b2c-consumer-asset-6-people-1' => [
            'default' => 'b2c-consumer-asset-6-people-1',
        ],

        'b2c-consumer-asset-finances' => [
            'medezi' => 'b2c-consumer-asset-5-finances-1',
            'default' => 'b2c-consumer-asset-5-finances-1',
        ],

        'b2c-consumer-asset-5-finances-1' => [
            'medezi' => 'b2c-consumer-asset-5-finances-1',
        ],

        'b2c-consumer-asset-6-finances-1' => [
            'default' => 'b2c-consumer-asset-6-finances-1',
        ],

        'b2c-consumer-1-finances-1' => [
            'default' => 'b2c-consumer-1-finances-1',
        ],

        'b2c-consumer-personal-6' => [
            'default' => 'b2c-consumer-personal-6',
        ],

        'b2c-consumer-personal-6-people-1' => [
            'default' => 'b2c-consumer-personal-6-people-1',
        ],

        'b2c-consumer-personal-6-finances-1' => [
            'default' => 'b2c-consumer-personal-6-finances-1',
        ],

        // B2B COMMERCIAL
        'b2b-commercial-individual-funding' => [
            'default' => 'b2b-commercial-individual-funding-8',
        ],

        'b2b-commercial-individual-asset' => [
            'default' => 'b2b-commercial-individual-asset-9',
        ],

        'b2b-commercial-funding' => [
            'default' => 'b2b-commercial-funding-8',
        ],

        'b2b-commercial-asset' => [
            'default' => 'b2b-commercial-asset-8',
        ],

        // B2B CONSUMER
        'b2b-consumer-personal' => [
            'default' => 'b2b-consumer-personal-8',
        ],

        'b2b-consumer-asset' => [
            'default' => 'b2b-consumer-asset-8',
        ],

        // LENDER SUBMISSION

        'lender-submission-now-finance' => [
            'default' => 'lender-submission-now-finance-3',
            'medezi' => 'lender-submission-now-finance-2',
        ],

        'lender-submission-society-one' => [
            'default' => 'lender-submission-society-one-3',
            'medezi' => 'lender-submission-society-one-2',
        ],

        'lender-submission-plenti' => [
            'default' => 'lender-submission-plenti-3',
            'medezi' => 'lender-submission-plenti-2',
        ],
        'lender-submission-pepper' => [
            'default' => 'lender-submission-pepper-4',
        ],

        'lender-submission-morris' => [
            'default' => 'lender-submission-morris-1',
        ],

        'lender-submission-wisr' => [
            'default' => 'lender-submission-wisr-1',
        ],

        'lender-submission-money-place' => [
            'default' => 'lender-submission-money-place-3',
        ],

        'lender-submission-money-3' => [
            'default' => 'lender-submission-money-3-1',
        ],

        'lender-submission-pepper-commercial' => [
            'default' => 'lender-submission-pepper-commercial-1',
        ],

        'lender-submission-finance-one' => [
            'default' => 'lender-submission-finance-one-1',
        ],

        'lender-submission-macquarie' => [
            'default' => 'lender-submission-macquarie-1',
        ],

        'lender-submission-westpac' => [
            'default' => 'lender-submission-westpac-1',
        ],

        'lender-submission-capital' => [
            'default' => 'lender-submission-capital-1',
        ],

        // ASSISTER FLOW
        'assister-view-consumer-asset' => [
            'default' => 'assister-view-consumer-asset',
        ],

        'assister-view-consumer-personal' => [
            'default' => 'assister-view-consumer-personal',
        ],

        'assister-view-commercial-asset' => [
            'default' => 'assister-view-commercial-asset',
        ],

        'assister-view-commercial-funding' => [
            'default' => 'assister-view-commercial-funding',
        ],

        'assister-view-commercial-individual-asset' => [
            'default' => 'assister-view-commercial-individual-asset',
        ],

        'assister-view-commercial-individual-funding' => [
            'default' => 'assister-view-commercial-individual-funding',
        ],

        'assister-view-consumer-personal-bid' => [
            'default' => 'assister-view-consumer-personal-bid-1',
        ],

        'assister-view-consumer-asset-bid' => [
            'default' => 'assister-view-consumer-asset-bid-1',
        ],

        'assister-edit-consumer-asset' => [
            'default' => 'assister-edit-consumer-asset',
        ],

        'assister-edit-consumer-personal' => [
            'default' => 'assister-edit-consumer-personal',
        ],

        'assister-edit-commercial-asset' => [
            'default' => 'assister-edit-commercial-asset',
        ],

        'assister-edit-commercial-funding' => [
            'default' => 'assister-edit-commercial-funding',
        ],

        'assister-edit-commercial-individual-asset' => [
            'default' => 'assister-edit-commercial-individual-asset-3',
        ],

        'assister-edit-commercial-individual-funding' => [
            'default' => 'assister-edit-commercial-individual-funding',
        ],

        'assister-edit-consumer-personal-bid' => [
            'default' => 'assister-edit-consumer-personal-bid-1',
        ],

        'assister-edit-consumer-asset-bid' => [
            'default' => 'assister-edit-consumer-asset-bid-1',
        ],

        // MARKETING FLOWS

        'flow-8-2' => [
            'default' => 'flow-8-2',
        ],

        'flow-5-5' => [
            'default' => 'flow-5-5',
        ],

        // B2B EDIT FLOW
        'b2b-edit-consumer-asset' => [
            'default' => 'b2b-edit-consumer-asset',
        ],
        'b2b-edit-consumer-personal' => [
            'default' => 'b2b-edit-consumer-personal',
        ],
        'b2b-edit-commercial-asset' => [
            'default' => 'b2b-edit-commercial-asset',
        ],
        'b2b-edit-commercial-funding' => [
            'default' => 'b2b-edit-commercial-funding',
        ],
        'b2b-edit-commercial-individual-asset' => [
            'default' => 'b2b-edit-commercial-individual-asset',
        ],
        'b2b-edit-commercial-individual-funding' => [
            'default' => 'b2b-edit-commercial-individual-funding',
        ],
        'b2b-edit-consumer-personal-bid' => [
            'default' => 'b2b-edit-consumer-personal-bid',
        ],
        'b2b-edit-consumer-asset-bid' => [
            'default' => 'b2b-edit-consumer-asset-bid',
        ],

        // B2B VIEW FLOW
        'b2b-view-consumer-asset' => [
            'default' => 'b2b-view-consumer-asset',
        ],
        'b2b-view-consumer-personal' => [
            'default' => 'b2b-view-consumer-personal',
        ],
        'b2b-view-commercial-asset' => [
            'default' => 'b2b-view-commercial-asset',
        ],
        'b2b-view-commercial-funding' => [
            'default' => 'b2b-view-commercial-funding',
        ],
        'b2b-view-commercial-individual-asset' => [
            'default' => 'b2b-view-commercial-individual-asset',
        ],
        'b2b-view-commercial-individual-funding' => [
            'default' => 'b2b-view-commercial-individual-funding',
        ],
        'b2b-view-consumer-personal-bid' => [
            'default' => 'b2b-view-consumer-personal-bid',
        ],
        'b2b-view-consumer-asset-bid' => [
            'default' => 'b2b-view-consumer-asset-bid',
        ],

    ],

    /*
     * TERM GROUP MAP
     */
    'term_group' => [

        'plenti' => [
            'default' => 'plenti-asset-submission',
            'individual' => 'plenti-personal-submission',
            'joint' => 'plenti-personal-submission',
        ],

        'now-finance' => [
            'default' => 'now-pl-submission-individual',
            'joint' => 'now-pl-submission-joint',
        ],

        'society-one' => [
            'default' => 'society-pl-submission',
        ],
        'pepper' => [
            'default' => 'pepper-asset-submission',
        ],
        'wisr' => [
            'default' => 'wisr-asset-submission',
            'individual' => 'wisr-personal-submission',
        ],
    ],

];
