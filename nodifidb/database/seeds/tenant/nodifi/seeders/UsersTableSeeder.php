<?php

namespace Database\Seeds\Tenant\Nodifi\Seeders;

use App\Http\Helpers\TenantUserHelpers;
use Database\Seeds\Tenant\UserSeeder;

class UsersTableSeeder extends UserSeeder
{
    protected function data(): array
    {
        if (config('app.env') === 'production') {

            /**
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
                'nodifi',
                'dealercell',
                'nucleus',
            ]);

            /**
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
                    'password' 			=> '7~zT@t*_ImAK',
                    'roles'				=> ['5-1', '1-1'], // admin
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

                // jitterbit admin user

                [
                    'active'			=> '1',
                    'username' 			=> 'jitterbit.user1',
                    'email'    			=> 'jitterbit.user1@nodifi.com.au',
                    'password' 			=> 'R84j%rg?O\ZG',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                // salesforce admin user

                [
                    'active'			=> '1',
                    'username' 			=> 'salesforce.user1',
                    'email'    			=> 'salesforce.user1@nodifi.com.au',
                    'password' 			=> '7~zT@t*_ImAK',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                // pink panda registered user

                [
                    'active'			=> '1',
                    'username' 			=> 'pinkpanda.user1',
                    'email'    			=> 'pinkpanda.user1@nodifi.com.au',
                    'password' 			=> 'J:ekt4XLkKjy',
                    'roles'				=> ['5-1'], // registered
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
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
                    'active'			=> '1',
                    'username' 			=> 'dev.user1',
                    'email'    			=> 'dev.positivegroup@gmail.com',
                    'password' 			=> '40]LFz9F2w(e',
                    'roles'				=> ['5-1', '1-1'], // admin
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
                    'active'			=> '1',
                    'username' 			=> 'dev.user2',
                    'email'    			=> 'dev2.positivegroup@gmail.com',
                    'password' 			=> 'w!!Lb,b6!9_.',
                    'roles'				=> ['5-1', '1-1'], // admin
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

                // test users to test user roles and permissions

                [
                    'active'			=> '1',
                    'username'          => 'admin',
                    'email'             => 'admin@user.com',
                    'password'          => 'ud)m^K7PYzWU',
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
                    'active'			=> '1',
                    'username' 			=> 'tenant_app_manager',
                    'email'    			=> 'app_manager@tenant.com',
                    'password' 			=> 'hrHULwvmg*y0',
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
                    'active'			=> '1',
                    'username' 			=> 'tenant_app_viewer',
                    'email'    			=> 'app_viewer@tenant.com',
                    'password' 			=> 'JwNTxSWO62#G',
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
                    'password' 			=> 'TedR!oa#AjcS',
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
                    'password' 			=> ')1wsb5HNXAI7',
                    'roles'    			=> ['4-3', '5-1'], // group-user_manager
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                // test users 1 - 10

                // registered b2b

                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user1',
                    'email'    			=> 'nodifi.user1@nodifi.com.au',
                    'password' 			=> 'n-8]LX$\n%D]',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                        'assister' => 0,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 0,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 0,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],

                // registered b2b

                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user2',
                    'email'    			=> 'nodifi.user2@nodifi.com.au',
                    'password' 			=> '10z@9M)WWUwD',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                        'assister' => 0,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 0,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 0,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                
                // group app manager

                [

                    'active'			=> '1',
                    'username' 			=> 'nodifi.user3',
                    'email'    			=> 'nodifi.user3@nodifi.com.au',
                    'password' 			=> '9OzVa9*+hR0r',
                    'roles'				=> ['5-1', '4-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                        'assister' => 0,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 1,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 1,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                
                // group app support

                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user4',
                    'email'    			=> 'nodifi.user4@nodifi.com.au',
                    'password' 			=> '6]C(9t#/2Zy3',
                    'roles'				=> ['5-1', '4-4'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                        'assister' => 0,
                        'can_submit_app_own' 							=> 0,
                        'can_submit_app_others' 						=> 1,
                        'can_select_app_owner_own' 						=> 0,
                        'can_select_app_owner_others' 					=> 1,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                
                // tenant app manager

                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user5',
                    'email'    			=> 'nodifi.user5@nodifi.com.au',
                    'password' 			=> 'PXQ5>4V.BDhH',
                    'roles'				=> ['5-1', '2-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                        'assister' => 0,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 1,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 1,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0,
                    ],
                ],
                
                // tenant app manager + assister

                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user6',
                    'email'    			=> 'nodifi.user6@nodifi.com.au',
                    'password' 			=> 'Y97%$jb;MtDt',
                    'roles'				=> ['5-1', '2-1'],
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

                // more

                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user7',
                    'email'    			=> 'nodifi.user7@nodifi.com.au',
                    'password' 			=> 'q*W},&cU:08b',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user8',
                    'email'    			=> 'nodifi.user8@nodifi.com.au',
                    'password' 			=> 'VVV?J%m{5vz|',
                        'roles'				=> ['5-1'],
                        'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user9',
                    'email'    			=> 'nodifi.user9@nodifi.com.au',
                    'password' 			=> '6Uu:m0f2BbNJ',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user10',
                    'email'    			=> 'nodifi.user10@nodifi.com.au',
                    'password' 			=> 'U[QF9zUc18-m',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],

                // test users 11 - 20

                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user11',
                    'email'    			=> 'nodifi.user11@nodifi.com.au',
                    'password' 			=> 'T6UJ*jm,?v0K',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 1, // bid user (chris requested this)
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user12',
                    'email'    			=> 'nodifi.user12@nodifi.com.au',
                    'password' 			=> '8f;h|C]Olwk@',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user13',
                    'email'    			=> 'nodifi.user13@nodifi.com.au',
                    'password' 			=> 'EO0^<?pf>qe&',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user14',
                    'email'    			=> 'nodifi.user14@nodifi.com.au',
                    'password' 			=> 'Ac4vX;|L1+fQ',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user15',
                    'email'    			=> 'nodifi.user15@nodifi.com.au',
                    'password' 			=> 'kR.Hk,Fd6iKt',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user16',
                    'email'    			=> 'nodifi.user16@nodifi.com.au',
                    'password' 			=> 'O?L6iaz{F1.8',
                        'roles'				=> ['5-1'],
                        'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user17',
                    'email'    			=> 'nodifi.user17@nodifi.com.au',
                    'password' 			=> 'M%_p&obBOo4X',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user18',
                    'email'    			=> 'nodifi.user18@nodifi.com.au',
                    'password' 			=> 'eP:-;\N$0L{%',
                        'roles'				=> ['5-1'],
                        'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user19',
                    'email'    			=> 'nodifi.user19@nodifi.com.au',
                    'password' 			=> 'tZKT2;nb;Q6p',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user20',
                    'email'    			=> 'nodifi.user20@nodifi.com.au',
                    'password' 			=> '1N{Dv3AZpGtD',
                        'roles'				=> ['5-1'],
                        'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],

                // test users 21 - 30

                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user21',
                    'email'    			=> 'nodifi.user21@nodifi.com.au',
                    'password' 			=> 'yYxt2*3QotEk',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 1,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user22',
                    'email'    			=> 'nodifi.user22@nodifi.com.au',
                    'password' 			=> 'i*FdC25aDFxe',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 1,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user23',
                    'email'    			=> 'nodifi.user23@nodifi.com.au',
                    'password' 			=> 'LoaBM4W7T@x7',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 1,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user24',
                    'email'    			=> 'nodifi.user24@nodifi.com.au',
                    'password' 			=> 'yn4%KXTa*8a3',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 1,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user25',
                    'email'    			=> 'nodifi.user25@nodifi.com.au',
                    'password' 			=> 'Vfy8LoX4@N8$',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 1,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user26',
                    'email'    			=> 'nodifi.user26@nodifi.com.au',
                    'password' 			=> '!TknyB!%4jPR',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 1,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user27',
                    'email'    			=> 'nodifi.user27@nodifi.com.au',
                    'password' 			=> 'q*3kJ@tCnMhb',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 1,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user28',
                    'email'    			=> 'nodifi.user28@nodifi.com.au',
                    'password' 			=> 'dPJPdJ@zAD8D',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 1,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user29',
                    'email'    			=> 'nodifi.user29@nodifi.com.au',
                    'password' 			=> '$n@*r%F2kFef',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 1,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user30',
                    'email'    			=> 'nodifi.user30@nodifi.com.au',
                    'password' 			=> '2JpBpW*vXU5@',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 1,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],

                // test users 31 - 35

                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user31',
                    'email'    			=> 'nodifi.user31@nodifi.com.au',
                    'password' 			=> 'Cbz7L6AMTq&P',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 0,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user32',
                    'email'    			=> 'nodifi.user32@nodifi.com.au',
                    'password' 			=> 'dib!qdPvv7#B',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 0,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user33',
                    'email'    			=> 'nodifi.user33@nodifi.com.au',
                    'password' 			=> 'mgPbNo@7M%c3',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 0,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user34',
                    'email'    			=> 'nodifi.user34@nodifi.com.au',
                    'password' 			=> 'cwH9E@L9th4W',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 0,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user35',
                    'email'    			=> 'nodifi.user35@nodifi.com.au',
                    'password' 			=> '4p9p^Prbs*wF',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 0,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],

                // users 36 - 38

                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user36',
                    'email'    			=> 'nodifi.user36@nodifi.com.au',
                    'password' 			=> '8Ln^^7M5tYUQ',
                    'roles'				=> ['5-1', '2-2'], // tenant app viewer
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user37',
                    'email'    			=> 'nodifi.user37@nodifi.com.au',
                    'password' 			=> 'L%6E#LsDJ3w6',
                    'roles'				=> ['5-1', '2-1'], // tenant app manager
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user38',
                    'email'    			=> 'nodifi.user38@nodifi.com.au',
                    'password' 			=> '69d4%JBiG9dD',
                    'roles'				=> ['5-1', '2-1', '2-3'], // tenant app manager & tenant app viewer
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                // motorscout

                [
                    'active'			=> '1',
                    'username' 			=> 'motorscout.user1',
                    'email'    			=> 'motorscout.user1@nodifi.com.au',
                    'password' 			=> '1]2T;2qk2Q,Y',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                // Group roles (manager & viewer)

                [
                    'groups'			=> ['1'],
                    'active'			=> '1',
                    'username' 			=> 'group1_app_manager',
                    'email'    			=> 'app_manager@group1.com',
                    'password' 			=> '7x#R9%S#jpiL',
                    'roles'    			=> ['4-1', '5-1'], // group app manager
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                [
                    'groups'			=> ['1'],
                    'active'			=> '1',
                    'username' 			=> 'group1_app_viewer',
                    'email'    			=> 'app_viewer@group1.com',
                    'password' 			=> 'UpEHJ3%Ym8*9',
                    'roles'    			=> ['4-2', '5-1'], // group app viewer
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                [
                    'groups'			=> ['2'],
                    'active'			=> '1',
                    'username' 			=> 'group2_app_manager',
                    'email'    			=> 'app_manager@group2.com',
                    'password' 			=> 'AmA$CvRp52c5',
                    'roles'    			=> ['4-1', '5-1'], // group app manager
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                [
                    'groups'			=> ['2'],
                    'active'			=> '1',
                    'username' 			=> 'group2_app_viewer',
                    'email'    			=> 'app_viewer@group2.com',
                    'password' 			=> 'Q&Som9oiCmPR',
                    'roles'    			=> ['4-2', '5-1'], // group app viewer
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                [
                    'groups'			=> ['3'],
                    'active'			=> '1',
                    'username' 			=> 'group3_app_manager',
                    'email'    			=> 'app_manager@group3.com',
                    'password' 			=> 'ZLPSoxSv4*k#',
                    'roles'    			=> ['4-1', '5-1'], // group app manager
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                [
                    'groups'			=> ['3'],
                    'active'			=> '1',
                    'username' 			=> 'group3_app_viewer',
                    'email'    			=> 'app_viewer@group3.com',
                    'password' 			=> 'VS3SSWosBe@w',
                    'roles'    			=> ['4-2', '5-1'], // group app viewer
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                // cybercx

                [
                    'active'			=> '1',
                    'username' 			=> 'cybercx.user0',
                    'email'    			=> 'cybercx.user0@nodifi.com.au',
                    'password' 			=> 'rAVJFSuaedN[[5sh',
                    'roles'				=> ['5-1', '1-1'], // admin - cybercx are the 1 exception for external admin users, as this is for the pen test
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                [
                    'active'			=> '1',
                    'username' 			=> 'cybercx.user1',
                    'email'    			=> 'cybercx.user1@nodifi.com.au',
                    'password' 			=> 'ZDFs^aP^90.*bFk6',
                    'roles'				=> ['5-1', '2-1'], // tenant app manager
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                [
                    'active'			=> '1',
                    'username' 			=> 'cybercx.user2',
                    'email'    			=> 'cybercx.user2@nodifi.com.au',
                    'password' 			=> 'Ukp.P8Qv^)!~QnCn',
                    'roles'				=> ['5-1'], // user
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> ['5'], // auto incrememnt id, not reliable (confirm after seed)
                ],

                // dealercell 1 (have added dealercell.user2 further down this seeder)

                [
                    'active'			=> '1',
                    'username' 			=> 'dealercell.user1',
                    'email'    			=> 'dealercell.user1@nodifi.com.au',
                    'password' 			=> '63!TXLD^M$$mX?zL',
                    'roles'				=> ['5-1'], // user
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['dealercell'],
                ],

                // gcfg-test (Genesis Chain Financial Group Test)

                [
                    'active'			=> '1',
                    'username' 			=> 'gcfg-test.user1',
                    'email'    			=> 'gcfg-test.user1@nodifi.com.au',
                    'password' 			=> 'M$eJqx-jGH-.E2tb',
                    'roles'				=> ['5-1'], // user
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> ['6'], // auto incrememnt id, not reliable (confirm after seed)
                ],

                // codecheck

                [
                    'active'			=> '1',
                    'username' 			=> 'codecheck.user1',
                    'email'    			=> 'codecheck.user1@nodifi.com.au',
                    'password' 			=> 'a2^PXOmlwX~y',
                    'roles'				=> ['5-1', '2-1'], // tenant app manager
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                        'can_submit_app_own' => 1,
                        'can_submit_app_others' => 1,
                        'can_select_app_owner_own' => 1,
                        'can_select_app_owner_others' => 1,
                    ],
                    'groups'			=> ['1'], // auto incrememnt id, not reliable (confirm after seed)
                ],

                [
                    'active'			=> '1',
                    'username' 			=> 'codecheck.user2',
                    'email'    			=> 'codecheck.user2@nodifi.com.au',
                    'password' 			=> 'MAq2FGq,hFkj',
                    'roles'				=> ['5-1'], // user
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                        'can_submit_app_own' => 1,
                        'can_submit_app_others' => 1,
                        'can_select_app_owner_own' => 1,
                        'can_select_app_owner_others' => 1,
                    ],
                    'groups'			=> ['1'], // auto incrememnt id, not reliable (confirm after seed)
                ],

                // dealercell 2

                [
                    'active'			=> '1',
                    'username' 			=> 'dealercell.user2',
                    'email'    			=> 'dealercell.user2@nodifi.com.au',
                    'password' 			=> 'xx%1=2*nk,:Wii$r',
                    'roles'				=> ['5-1', '4-1'], // group app manager
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['dealercell'],
                    
                ],

                // dealercell 3

                [
                    'active'			=> '1',
                    'username' 			=> 'dealercell.user3',
                    'email'    			=> 'dealercell.user3@nodifi.com.au',
                    'password' 			=> 'Bg84vYir6=GN-AVv',
                    'roles'				=> ['5-1'], // user
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['dealercell'],
                    
                ],

                // erin
                [
                    'active'			=> '1',
                    'username' 			=> 'erin.fitzgerald',
                    'email'    			=> 'erin.fitzgerald@nodifi.com.au',
                    'password' 			=> 'Pg85vYir6=GY-AMv',
                    'roles'				=> ['5-1'], //user
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 0,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 0,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],

                // nucleus

                [
                    'active'			=> '1',
                    'username' 			=> 'nucleus.user1',
                    'email'    			=> 'nucleus.user1@nodifi.com.au',
                    'password' 			=> 'J)JP(7eHxRRA',
                    'roles'				=> ['5-1'], // user
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nucleus'],
                    
                ],

                // bryce

                [
                    'active'			=> '1',
                    'username' 			=> 'bryce.donato-edwards',
                    'email'    			=> 'bryce.donato-edwards@nodifi.com.au',
                    'password' 			=> 'K!JP=9dHxRyC',
                    'roles'				=> ['5-1'], // user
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
                    'groups'			=> $groupIds['nodifi'],
                    
                ],

                // aidan evenas

                [
                    'active'			=> '1',
                    'username' 			=> 'aidan.evans',
                    'email'    			=> 'aidan.evans@nodifi.com.au',
                    'password' 			=> 'As~s6>G0apE%8#W*',
                    'roles'				=> ['5-1'], // user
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
                    'groups'			=> $groupIds['nodifi'],
                    
                ],

                // elliot bloem

                [
                    'active'			=> '1',
                    'username' 			=> 'elliot.bloem',
                    'email'    			=> 'elliot.bloem@nodifi.com.au',
                    'password' 			=> 'v(@7~(&-*O5?yTv}',
                    'roles'				=> ['5-1'], // user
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
                    'groups'			=> $groupIds['nodifi'],
                    
                ],

                // valid bid user in SF
                [
                    'active'			=> '1',
                    'username' 			=> 'bidbroker.065099',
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
                        'attach_to_users_on_applications_updated' 		=> 0,
                    ],
                    'groups'			=> $groupIds['nodifi'],

                ],

                // chris tilley

                [
                    'active'			=> '1',
                    'username' 			=> 'chris.tilley',
                    'email'    			=> 'chris.tilley@nodifi.com.au',
                    'password' 			=> 'aePh?iegh6Iev*ai',
                    'roles'				=> ['5-1'], // user
                    'user_settings'		=> [
                        'bid'                                           => 0,
                        'b2b'                                           => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 0,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 0,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0,
                    ],
                    'groups'			=> $groupIds['nodifi'],

                ],
            ];
        }
    }
}
