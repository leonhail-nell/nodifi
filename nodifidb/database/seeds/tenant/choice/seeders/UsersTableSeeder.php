<?php

namespace Database\Seeds\Tenant\Choice\Seeders;

use App\Http\Helpers\TenantUserHelpers;
use App\Models\Application\Organisation;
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
                    // 'organisation_id'	=> Organisation::slug('fast'),
                    'active'			=> '1',
                    'username' 			=> 'dave',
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

             /**
             *
             * Groups
             *
             * Get the group ids via gorup slug, so we can relate users to those groups e.g.
             * to relate a user to the 'nodifi' group:
             *
             * [
             *     // ...
             *    'groups'	=> $groupIds['nodifi'],
             * ]
             *
             * If the group slugs passed to getIdsForGroupDependencies are not found, an error will be thrown
             */

            $groupIds = $this->getIdsForGroupDependencies([
                'choice',
            ]);

            /*
             * note:
             * * Please ALWAYS ADD 'registered' role (5-1) to a new user.
             * * Roles that are here replace the existing roles the user already has if the seeder is re-run
             */

            return [

                // nodifi data admin user (for making calls to this API from the codebase)

                [
                    // 'organisation_id'	=> Organisation::slug('fast'),
                    'active'			=> '1',
                    'username' 			=> 'nodifidata.user1',
                    'email'    			=> 'nodifidata.user1@nodifi.com.au',
                    'password' 			=> 't`fD91Yo=ERw',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                // jitterbit admin user

                [
                    // 'organisation_id'	=> Organisation::slug('fast'),
                    'active'			=> '1',
                    'username' 			=> 'jitterbit.user1',
                    'email'    			=> 'jitterbit.user1@nodifi.com.au',
                    'password' 			=> 'nW7qXzY16n#D',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                // internal admin users (for our developers)

                [
                    // 'organisation_id'	=> Organisation::slug('fast'),
                    'active'			=> '1',
                    'username' 			=> 'developer',
                    'email'    			=> 'developer@nodifi.com.au',
                    'password' 			=> 'vpj(S.Dbzjg[W4o',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                        'assister' => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 1,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 1,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0,
                    ],
                ],

                [
                    // 'organisation_id'	=> Organisation::slug('fast'),
                    'active'			=> '1',
                    'username' 			=> 'dev.user1',
                    'email'    			=> 'dev.positivegroup@gmail.com',
                    'password' 			=> 'TrXmnj5lR`V+',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                [
                    // 'organisation_id'	=> Organisation::slug('fast'),
                    'active'			=> '1',
                    'username' 			=> 'dev.user2',
                    'email'    			=> 'dev2.positivegroup@gmail.com',
                    'password' 			=> 'n{w?%p^&10K8',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                // test users to test user roles and permissions

                [
                    // 'organisation_id'	=> Organisation::slug('fast'),
                    'active'			=> '1',
                    'username'          => 'admin',
                    'email'             => 'admin@user.com',
                    'password'          => 'MyzEh^Rfo*N1',
                    'roles'    			=> ['1-1', '5-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                        'assister' => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 1,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 1,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0,
                    ],
                ],
                [
                    // 'organisation_id'	=> Organisation::slug('fast'),
                    'active'			=> '1',
                    'username' 			=> 'tenant_app_manager',
                    'email'    			=> 'app_manager@tenant.com',
                    'password' 			=> 'YE%Djwu6s^&P',
                    'roles'    			=> ['2-1', '5-1'], // tenant-app-manager
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 1,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 1,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0,
                    ],
                ],
                [
                    // 'organisation_id'	=> Organisation::slug('fast'),
                    'active'			=> '1',
                    'username' 			=> 'tenant_app_viewer',
                    'email'    			=> 'app_viewer@tenant.com',
                    'password' 			=> 'VL!(6DHxb5sz',
                    'roles'    			=> ['2-2', '5-1'], // tenant-app-viewer
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
                [
                    // 'organisation_id'	=> Organisation::slug('fast'),
                    'active'			=> '1',
                    'username' 			=> 'tenant_user_manager',
                    'email'    			=> 'user_manager@tenant.com',
                    'password' 			=> 'd1HeuCNg)rOy',
                    'roles'    			=> ['2-3', '5-1'], // tenant-user_manager
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
                [
                    // 'organisation_id'	=> Organisation::slug('fast'),
                    'active'			=> '1',
                    'username' 			=> 'group_user_manager',
                    'email'    			=> 'user_manager@group.com',
                    'password' 			=> 's7)@&ixr3Xyu',
                    'roles'    			=> ['4-3', '5-1'], // group-user_manager
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
                // salesforce admin user
                [
                    // 'organisation_id'	=> Organisation::slug('fast'),
                    'active'			=> '1',
                    'username' 			=> 'salesforce.user1',
                    'email'    			=> 'salesforce.user1@nodifi.com.au',
                    'password' 			=> 'r6K$=b<gGq0r',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                // choice dev users (e.g. to test API integrations)

                [
                    // 'organisation_id'	=> Organisation::slug('fast'),
                    'active'			=> '1',
                    'username' 			=> 'choice.user1',
                    'email'    			=> 'choice.user1@nodifi.com.au',
                    'password' 			=> '5hijxkHRDo*j',
                    'roles'				=> ['5-1', '2-1'], // tenant-app-manager
                    'user_settings'		=> [
                        'bid' => 1,
                        'b2b' => 1,
                    ],
                ],
                [
                    // 'organisation_id'	=> Organisation::slug('fast'),
                    'active'			=> '1',
                    'username' 			=> 'choice.user2',
                    'email'    			=> 'choice.user2@nodifi.com.au',
                    'password' 			=> 'tq7yO2~*P[%8',
                    'roles'				=> ['5-1'], // registered
                    'user_settings'		=> [
                        'bid' => 1,
                        'b2b' => 1,
                    ],
                ],

                // valid bid user in SF
                [
                    'active'			=> '1',
                    'username' 			=> 'bidbroker.065215',
                    'email'    			=> 'bidbroker@nodifi.com.au',
                    'password' 			=> 'b!@9-(&-*O1?yTva',
                    'roles'				=> ['5-1'], // registered
                    'user_settings'		=> [
                        'bid'                                           => 1,
                        'b2b'                                           => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 0,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 0,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0
                    ],
                    'groups'			=> $groupIds['choice'],
                    
                ],
            ];
        }
    }
}
