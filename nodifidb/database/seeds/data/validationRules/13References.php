<?php

return [
    'resource_type' => 'references',
    'rules' => [
        'business_name' => 'nullable|string|max:128',
        'email'         => 'nullable|string|max:255',
        'is_business'   => 'nullable|string|max:20',
        'phone'         => 'required|string|max:255',
        'date'          => 'nullable|date',
        'relationship'  => 'nullable|string|max:255',
    ],
];