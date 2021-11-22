<?php


return [

    'mode' => env('SOCIETYONE_MODE', 'development'), 
	
    'rate-estimate' => [

        'url' => env('SOCIETYONE_API_ENDPOINT', 'https://uat-partner-api.societyone.com.au/get-rate-estimate')

    ],
    'aggregator-id' => env('SOCIETYONE_AGGREGATOR_ID', '924b1756-7850-45ff-b22f-32f279f0fbcf'),
    'broker-id' => env('SOCIETYONE_BROKER_ID', '5224e4b1-40de-4b7e-b72e-a6217b5d8bba'),
    'api-key' => env('SOCIETYONE_API_KEY', '6054056f-136d-4826-a913-1b25787cbca5'),

];

?>