<?php

use App\Nodifi\BrokerBible\Parser;

return [
    'document_id' => env('BROKER_BIBLE_DOCUMENT_ID'),

    'sheets' => [
        [
            'id' => env('BROKER_BIBLE_CONSUMER_SECURED_SHEET'),
            'type' => Parser::CONSUMER_SECURED,
        ],
        [
            'id' => env('BROKER_BIBLE_CONSUMER_UNSECURED_SHEET'),
            'type' => Parser::CONSUMER_UNSECURED,
        ],
        [
            'id' => env('BROKER_BIBLE_CONSUMER_OTHER_INCOME_SHEET'),
            'type' => Parser::CONSUMER_OTHER_INCOME,
        ],
        [
            'id' => env('BROKER_BIBLE_COMMERCIAL_SECURED_SHEET'),
            'type' => Parser::COMMERCIAL_SECURED,
        ],
        [
            'id' => env('BROKER_BIBLE_COMMERCIAL_UNSECURED_SHEET'),
            'type' => Parser::COMMERCIAL_UNSECURED,
        ],
        [
            'id' => env('BROKER_BIBLE_COMMERCIAL_LOW_DOC_SHEET'),
            'type' => Parser::COMMERCIAL_LOW_DOC,
        ],
    ],
];
