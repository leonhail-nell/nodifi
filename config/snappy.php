<?php

return [

    'pdf' => [
        'enabled' => true,
        'binary' => env('WKHTML_TO_PDF', '/usr/local/bin/wkhtmltopdf'),
        'timeout' => false,
        'options' => [],
    ],
    'image' => [
        'enabled' => true,
        'binary' => env('WKHTML_TO_IMAGE', '/usr/local/bin/wkhtmltoimage'),
        'timeout' => false,
        'options' => [],
    ],

];
