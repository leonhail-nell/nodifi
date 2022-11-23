<?php

namespace Database\Seeds\Tenant\Nectar\Seeders;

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

                // PRODUCTION

                /*
                *
                * Passwords
                * --------------------------------------------------------------------------------------------------
                * The password is generated at random with the intention of it being replaced (for security reasons). 
                * To set the password, after this seeder runs, do the following in CLI:
                * //// art tinker
                * //// >>>  Hash::make('YOUR PASSWORD HERE');
                * Manually copy the hashed output into the password field for this user in the central database
                * Especially on PROD env, the password must be STRONG and UNIQUE against all other environments
                * 
                * Reseeding will not reset the password (this is intended behaviour).
                */

                // dave

                [
                    'active'			=> '1',
                    'username' 			=> 'dave',
                    'email'    			=> 'dave.longbottom@nodifi.com.au',
                    'password' 			=> TenantUserHelpers::randomPassword(),
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid'                                           => 0,
                        'b2b'                                           => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 1,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 1,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0
                    ],
                ],

                // developer

                [
                    'active'			=> '1',
                    'username' 			=> 'developer',
                    'email'    			=> 'developer@nodifi.com.au',
                    'password' 			=> TenantUserHelpers::randomPassword(),
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid'                                           => 0,
                        'b2b'                                           => 1,
                        'assister'                                      => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 1,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 1,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0,
                    ],
                ],

                // nodifidata.user1

                [
                    'active'			=> '1',
                    'username' 			=> 'nodifidata.user1',
                    'email'    			=> 'nodifidata.user1@nodifi.com.au',
                    'password' 			=> TenantUserHelpers::randomPassword(),
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid'                                           => 0,
                        'b2b'                                           => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 1,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 1,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0
                    ],
                ],

                // salesforce.user1

                [
                    'active'			=> '1',
                    'username' 			=> 'salesforce.user1',
                    'email'    			=> 'salesforce.user1@nodifi.com.au',
                    'password' 			=> TenantUserHelpers::randomPassword(),
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid'                                           => 0,
                        'b2b'                                           => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 1,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 1,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0
                    ],
                ],

            ];
        } else {

            // NOT PROD (dev, local, etc)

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
                'nectar'
            ]);

            /*
             * note:
             * * Please ALWAYS ADD 'registered' role (5-1) to a new user.
             * * Roles that are here replace the existing roles the user already has if the seeder is re-run
             */

            return [

                // nodifi data admin user (for making calls to this API from the codebase)

                [
                    'active'			=> '1',
                    'username' 			=> 'nodifidata.user1',
                    'email'    			=> 'nodifidata.user1@nodifi.com.au',
                    'password' 			=> 't`fD91Yo=ERw',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid'                                           => 0,
                        'b2b'                                           => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 1,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 1,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0
                    ],
                ],

                // internal admin users (for our developers)

                [
                    'active'			=> '1',
                    'username' 			=> 'developer',
                    'email'    			=> 'developer@nodifi.com.au',
                    'password' 			=> 'vpj(S.Dbzjg[W4o',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid'                                           => 0,
                        'b2b'                                           => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 0,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 0,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0
                    ],
                ],

                // salesforce admin user
                [
                    'active'			=> '1',
                    'username' 			=> 'salesforce.user1',
                    'email'    			=> 'salesforce.user1@nodifi.com.au',
                    'password' 			=> 'r6K$=b<gGq0r',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid'                                           => 0,
                        'b2b'                                           => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 1,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 1,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0
                    ],
                ],

                // nectar dev users (e.g. to test API integrations)

                [
                    'active'			=> '1',
                    'username' 			=> 'nectar.user1',
                    'email'    			=> 'nectar.user1@nodifi.com.au',
                    'password' 			=> 'Ng3MRR{XaQla',
                    'roles'				=> ['5-1', '2-1'], // tenant-app-manager
                    'user_settings'		=> [
                        'bid'                                           => 1,
                        'b2b'                                           => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 1,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 1,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0
                    ],
                ],

                [
                    'active'			=> '1',
                    'username' 			=> 'nectar.user2',
                    'email'    			=> 'nectar.user2@nodifi.com.au',
                    'password' 			=> '47^}8A&^YDRj',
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
                    'groups'			=> $groupIds['nectar'],
                ],

                // valid bid user in SF
                [
                    'active'			=> '1',
                    'username' 			=> 'bidbroker.065767',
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
                    'groups'			=> $groupIds['nectar'],
                    
                ],
            ];
        }
    }
}
