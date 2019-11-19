<?php

// Rules -> Actor -> Action -> Action Receiver -> sub rules [ 'actor fields' => 'action reciever fields']

return [
    'rules' => [
        'user' => [
            'view'   => [],
            'create' => [
                'user' => [
                    '*'                   => 'role=applicant',
                    'role=group_manager'  => 'role=broker,group_manager|default:group=inherit',
                    'role=tenant_manager' => 'role=*'
                ]
            ],
            'update' => [

            ]
        ]
    ]
];
