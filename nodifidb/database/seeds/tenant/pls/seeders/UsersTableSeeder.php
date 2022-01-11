<?php

namespace Database\Seeds\Tenant\Pls\Seeders;

use App\Http\Helpers\TenantUserHelpers;
use Database\Seeds\Tenant\UserSeeder;

class UsersTableSeeder extends UserSeeder
{
    protected function data(): array
    {
        if (config('app.env') === 'production') {

            /*
             * note:
             * * Please ALWAYS ADD 'registered' role (5-1) to a new user.
             * * Roles that are here replace the existing roles the user already has if the seeder is re-run
             */

            return [

                // ON PRODUCTION !!! - we will only ever seed the 1 admin user.

                // We will then use that user to add other uses via the API (either via Postman or integration)

                // This will create the admin (dave) user with a random password that we'll never know.

                // Once seeded, we can use tha password reset API endpoints to set the password outside of the codebase.

                // Note: Reseeding will not reset the password (this is intended behaviour).

                // dave

                [
                    'active'			=> '1',
                    'username' 			=> 'admin',
                    'email'    			=> 'dave.longbottom@positivegroup.com.au',
                    'password' 			=> TenantUserHelpers::randomPassword(),
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
            ];
        } else {

            /*
             * note:
             * * Please ALWAYS ADD 'registered' role (5-1) to a new user.
             * * Roles that are here replace the existing roles the user already has if the seeder is re-run
             */

            return [

                // jitterbit admin user

                [
                    'active'			=> '1',
                    'username' 			=> 'jitterbit',
                    'email'    			=> 'jitterbit.user1@nodifi.com.au',
                    'password' 			=> '98r*iK&d$zh2',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                // salesforce admin user

                [
                    'active'			=> '1',
                    'username' 			=> 'salesforce',
                    'email'    			=> 'salesforce.user1@nodifi.com.au',
                    'password' 			=> '8e%NX9$&%2*q',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                // test users to test user roles and permissions

                [
                    'active'			=> '1',
                    'username'          => 'admin',
                    'email'             => 'admin@user.com',
                    'password'          => 'Y&8#*2G5&2Yv',
                    'roles'    			=> ['1-1', '5-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'tenant_app_manager',
                    'email'    			=> 'app_manager@tenant.com',
                    'password' 			=> '^aU*KwjNVG6z',
                    'roles'    			=> ['2-1', '5-1'], // tenant-app-manager
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'tenant_app_viewer',
                    'email'    			=> 'app_viewer@tenant.com',
                    'password' 			=> 'RE2Fcqqw#bHy',
                    'roles'    			=> ['2-2', '5-1'], // tenant-app-viewer
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'tenant_user_manager',
                    'email'    			=> 'user_manager@tenant.com',
                    'password' 			=> '6j#YJYjD9#Na',
                    'roles'    			=> ['2-3', '5-1'], // tenant-user_manager
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'group_user_manager',
                    'email'    			=> 'user_manager@group.com',
                    'password' 			=> 'FLUXGN!jq4sP',
                    'roles'    			=> ['4-3', '5-1'], // group-user_manager
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user1',
                    'email'    			=> 'nodifi.user1@nodifi.com.au',
                    'password' 			=> 'Wqwi6RbjZ3$P',
                    'roles'				=> ['5-1'], // regular registered user
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
            ];
        }
    }
}
