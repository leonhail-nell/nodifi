<?php


return [
    
    'society-one' => [
        'mode' => env('SOCIETYONE_MODE', 'development'), 
        'rate-estimate' => [
            'url' => env('SOCIETYONE_API_ENDPOINT', 'https://uat-partner-api.societyone.com.au/get-rate-estimate')
        ],
        'aggregator-id' => env('SOCIETYONE_AGGREGATOR_ID', '924b1756-7850-45ff-b22f-32f279f0fbcf'),
        'broker-id' => env('SOCIETYONE_BROKER_ID', '5224e4b1-40de-4b7e-b72e-a6217b5d8bba'),
        'api-key' => env('SOCIETYONE_API_KEY', '6054056f-136d-4826-a913-1b25787cbca5'), 
    ],

    'plenti' => [
        'mode' => env('PLENTI_MODE', 'development'),
        'get-rate' => [
            'url' => env('PLENTI_API_ENDPOINT', 'https://api.plenti.com.au/FinanceQuote/application/quote')
        ],
        'partner-id' => env('PLENTI_PARTNER_ID', '7654f00e-27eb-4a11-afbb-f41a8f61b16c'),
    ]

];

?>