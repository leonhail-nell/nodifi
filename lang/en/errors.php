<?php

return [
    'title' => [
        '400' => '400: Bad Request.',
        '401' => '401: Unauthorized.',
        '403' => '403: Forbidden.',
        '404' => '404: Not found.',
        '419' => '419: Page expired.',
        '429' => '429: Too many requests.',
        '500' => '500: Internal server error.',
        '503' => '503: Service unavailable.',
        'default' => 'Sorry, an error occurred.',
    ],
    'message' => [
        '401' => 'You do not have access to the requested resource.',
        '403' => 'Please log in to access this resource.',
        '404' => 'Sorry, the requested resource could not be found.',
        '419' => 'Please refresh the page and try again.',
        '429' => 'You\'ve made too many requests to our servers. Please wait a minute and try again.',
        '500' => 'Refresh the page and try again. If the error persists, please contact support.',
        '503' => 'Sorry, we are doing some maintenance. Please check back again soon.',
        'default' => 'Refresh the page and try again. If the error persists, please contact support.',
    ],
];
