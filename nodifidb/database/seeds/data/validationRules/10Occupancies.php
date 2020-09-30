<?php

return [
    'resource_type' => 'occupancies',
    'rules' => [
        'start_date'            => 'nullable|date',
        'end_date'              => 'nullable|date',
        'residential_situation' => 'nullable|string|max:255',
        'occupancy_situation'   => 'nullable|string|max:255',
    ],
];