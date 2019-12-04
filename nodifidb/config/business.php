<?php

/*
 *  `PERMISSIONS`
 *
 *  Rules -> Actor -> Action -> Action Receiver -> sub rules [ 'actor fields' => 'action reciever fields']
 *  if 'actor fields' have `_r_` => `relationship model`_r_`relationship model field`
 *
 * */

/*
 * `TRANSACTIONS`
 *
 *
 * */

return [
    'rules' => [
        'permissions' => [
            'user' => [
                'view' => [
                    'user' => [
                        ''
                    ]
                ],
                'create' => [
                    'user' => [
                        '*' => 'role_r_name=guest',
                        'role_r_name=applicant' => 'role_r_name=guest',
                        'role_r_name=broker' => 'role_r_name=broker,guest',
                        'role_r_name=group_manager' => 'role_r_name=broker,group_manager,guest',
                        'role_r_name=tenant_manager' => 'role_r_name=tenant_manager,group_manager,broker,guest,applicant'
                    ]
                ],
                'update' => [

                ]
            ]
        ],
        'transactions' => [
            'user' => [
                'create' => [
                    'user' => [
                        'group'
                    ]
                ]
            ]
        ]
    ]
];
