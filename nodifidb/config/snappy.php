<?php

$binary = in_array(config('app.env'), ['local', 'prod']) ? 
    base_path('vendor\wemersonjanuario\wkhtmltopdf-windows\bin\64bit\wkhtmltopdf') :
    env('WKHTML_TO_PDF', '/usr/local/bin/wkhtmltopdf');

return [


    'pdf' => [
        'enabled' => true,
        'binary' => $binary,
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