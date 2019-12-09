<?php

return [
    'rules'     => [
        /*
        *  `PERMISSIONS`
        *
        *  Rules -> Actor -> Action -> Action Receiver -> sub rules [ 'actor fields' => 'action reciever fields']
        *  if 'actor fields' have `_r_` it means => `relationship model`_r_`relationship model field`
        *
        * */
        'permissions' => [
            'user' => [
                'view'   => [],
                'create' => [
                    'user' => [
                        '*' => 'role_r_name=guest',
                        'role_r_name=applicant' => 'role_r_name=guest',
                        'role_r_name=broker' => 'role_r_name=broker,guest',
                        'role_r_name=group_manager' => 'role_r_name=broker,group_manager,guest',
                        'role_r_name=tenant_manager' => 'role_r_name=tenant_manager,group_manager,broker,guest,applicant'
                    ]
                ],
                'update' => [],
                'delete' => []
            ],
        ],

        /*
        * `TRANSACTIONS`
        *
        *
        * */

        'transactions' => [],

        /*
         *  `
         *
         * */
    ],
    'authscope' => [
        'api' => [
            'default'    => [
                'login'        => [],
                'logout'       => [],
                'users-create' => [
                    'auth:api',
                    'can:create,App\User'
                ]
            ],
            env('TPA_1') => [
                'noauth' => [
                    'get'  => [
                        'types',
                        'applications'
                    ],
                    'post' => [
                        'login',
                        'applications-create',
                        'loans-create',
                        'people-create',
                        'businesses-create',
                        'references-create',
                        'addresses-create',
                        'occupancies-create',
                        'purchases-create',
                        'boxes-create',
                        'assets-create',
                        'liabilities-create',
                        'incomes-create',
                        'expenses-create',
                        'linkers-create',
                        'users-create-guest-application'
                    ]
                ]
            ]
        ],
    ]
];
