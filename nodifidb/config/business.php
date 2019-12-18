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
            'noauth' => [
                env('TPA_1') => [
                    'GET'  => [
                        'api:v1:users.index',
                        'api:v1:types.index',
                        'api:v1:groups.index',
                    ],
                    'POST' => [
                        'api:v1:addresses.create',
                        'api:v1:applications.create',
                        'api:v1:assets.create',
                        'api:v1:boxes.create',
                        'api:v1:businesses.create',
                        'api:v1:expenses.create',
                        'api:v1:incomes.create',
                        'api:v1:liabilities.create',
                        'api:v1:linkers.create',
                        'api:v1:loans.create',
                        'api:v1:occupancies.create',
                        'api:v1:people.create',
                        'api:v1:purchases.create',
                        'api:v1:references.create',
                    ]
                ]
            ]
        ],
    ]
];
