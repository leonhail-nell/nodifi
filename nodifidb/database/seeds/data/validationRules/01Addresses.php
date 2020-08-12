<?php

return [
    'resource_type' => 'addresses',
    'rules' => [
        'street_number' => 'nullable|string|max:40',
        'street_name'   => 'nullable|string|max:255',
        'street_type'   => 'nullable|string|max:50',
        'suburb'        => 'nullable|string|max:80',
        'state'         => 'nullable|string|max:255',
        'postcode'      => 'nullable|string|max:20',
        'country'       => 'nullable|string|max:255',
    ],
];