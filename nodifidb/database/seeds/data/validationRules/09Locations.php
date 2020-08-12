<?php

return [
    'resource_type' => 'locations',
    'rules' => [
        'name' => 'required|string|max:255',
        'postcode' => 'nullable|integer|digits_between:4,5',
        'locality' => 'nullable|string|max:255',
        'state_abr' => 'nullable|string|max:255',
        'country' => 'nullable|string|max:255',
    ],
];