<?php

return [
    'bid-documents' => [
        'recipients' => explode(',', env('REPORTING_BID_DOCUMENT_RECIPIENTS') ?: ''),
    ],
];
