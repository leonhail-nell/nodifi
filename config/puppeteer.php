<?php

return [
    'skip_pdf_generation' => env('SKIP_PDF_GENERATION'),

    'node_binary_path' => env('NODE_BINARY_PATH', '/usr/local/bin/node'),

    'npm_binary_path' => env('NPM_BINARY_PATH', '/usr/local/bin/npm'),

    'chrome_profile_path' => env('CHROME_PROFILE_PATH'),

    'chrome_executable_path' => env('CHROME_EXECUTABLE_PATH', '/usr/bin/chromium'),
];
