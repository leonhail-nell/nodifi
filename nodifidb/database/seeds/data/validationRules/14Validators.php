<?php

return [
    'resource_type' => 'validators',
    'rules' => [
        'subclass'         => 'nullable|string|max:80',
        'name'             => 'nullable|string|max:255',
        'home_affairs_url' => 'nullable|string|max:255',
    ],
];