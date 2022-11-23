<?php

namespace Database\Seeds\Tenant\Loanmarket\Seeders;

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
                'loanmarket',
                'nucleus',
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
                    'password' 			=> 'nW7qXzY16n#D',
                    'roles'				=> ['5-1', '1-1'], // admin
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
                    'password' 			=> 'TrXmnj5lR`V+',
                    'roles'				=> ['5-1', '1-1'], // admin
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],

                [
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
                    'active'			=> '1',
                    'username' 			=> 'group_user_manager',
                    'email'    			=> 'user_manager@group.com',
                    'password' 			=> 's7)@&ixr3Xyu',
                    'roles'    			=> ['4-3', '5-1'], // group-user_manager
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['loanmarket'],
                ],
                // salesforce admin user
                [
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

                // loanmarket dev users (e.g. to test API integrations)

                [
                    'active'			=> '1',
                    'username' 			=> 'loanmarket.user1',
                    'email'    			=> 'loanmarket.user1@nodifi.com.au',
                    'password' 			=> 'U1SS66i?$ZbK',
                    'roles'				=> ['5-1', '2-1'], // tenant-app-manager
                    'user_settings'		=> [
                        'bid' => 1,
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
                    'username' 			=> 'loanmarket.user2',
                    'email'    			=> 'loanmarket.user2@nodifi.com.au',
                    'password' 			=> 'I6IsUay}%koW',
                    'roles'				=> ['5-1'], // registered
                    'user_settings'		=> [
                        'bid' => 1,
                        'b2b' => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 0,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 0,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0,
                    ],
                    'groups'			=> $groupIds['loanmarket'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'demo.broker2',
                    'email'    			=> 'demo.broker2@loanmarket.com.au',
                    'password' 			=> 'nodifytestloanmarket',
                    'roles'				=> ['5-1'], // registered
                    'user_settings'		=> [
                        'bid' => 1,
                        'b2b' => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 0,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 0,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0,
                    ],
                    'groups'			=> $groupIds['loanmarket'],
                ],

                // user for loanmarket to give to a 3rd party for testing

                [
                    'active'			=> '1',
                    'username' 			=> 'loanmarket.3p.user1',
                    'email'    			=> 'loanmarket.3p.user1@nodifi.com.au',
                    'password' 			=> 'QWR1eSd&##-[D}70',
                    'roles'				=> ['5-1', '2-1'], // tenant-app-manager
                    'user_settings'		=> [
                        'bid' => 1,
                        'b2b' => 1,
                        "locked_rate" => 0,
                        "locked_discount" => 0,
                        "can_submit_app_own" => 1,
                        "can_submit_app_others" => 1,
                        "can_select_app_owner_own" => 1,
                        "can_select_app_owner_others" => 1,
                        "attach_to_users_on_applications_created" => 0,
                        "attach_to_users_on_applications_updated" => 0,
                    ],
                ],

                // codecheck

                [
                    'active'			=> '1',
                    'username' 			=> 'codecheck.user1',
                    'email'    			=> 'codecheck.user1@nodifi.com.au',
                    'password' 			=> 'W5n5A3L?s!F0',
                    'roles'				=> ['5-1', '2-1'], // tenant app manager
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                        'can_submit_app_own' => 1,
                        'can_submit_app_others' => 1,
                        'can_select_app_owner_own' => 1,
                        'can_select_app_owner_others' => 1,
                    ],
                    'groups'			=> $groupIds['loanmarket'],
                ],

                [
                    'active'			=> '1',
                    'username' 			=> 'codecheck.user2',
                    'email'    			=> 'codecheck.user2@nodifi.com.au',
                    'password' 			=> 'wCIW$6{3~SNQ',
                    'roles'				=> ['5-1'], // user
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                        'can_submit_app_own' => 1,
                        'can_submit_app_others' => 1,
                        'can_select_app_owner_own' => 1,
                        'can_select_app_owner_others' => 1,
                    ],
                    'groups'			=> $groupIds['loanmarket'],
                ],

                // test users 1 - 10

                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user1',
                    'email'    			=> 'nodifi.user1@nodifi.com.au',
                    'password' 			=> 'eEG679cyX?ir',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                        'can_submit_app_own' 							=> 1,
                        'can_submit_app_others' 						=> 0,
                        'can_select_app_owner_own' 						=> 1,
                        'can_select_app_owner_others' 					=> 0,
                        'attach_to_users_on_applications_created' 		=> 0,
                        'attach_to_users_on_applications_updated' 		=> 0,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user2',
                    'email'    			=> 'nodifi.user2@nodifi.com.au',
                    'password' 			=> 'r1$~ajNj3,Z=',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user3',
                    'email'    			=> 'nodifi.user3@nodifi.com.au',
                    'password' 			=> 'xO_-%bPx|3Tp',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user4',
                    'email'    			=> 'nodifi.user4@nodifi.com.au',
                    'password' 			=> 'UHE35gZV(3C}',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user5',
                    'email'    			=> 'nodifi.user5@nodifi.com.au',
                    'password' 			=> 'R<%(W!5}h>DG',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user6',
                    'email'    			=> 'nodifi.user6@nodifi.com.au',
                    'password' 			=> 'Fhk;SAPID)d7',
                    'roles'				=> ['5-1'],
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],
                [
                    'active'			=> '1',
                    'username' 			=> 'nodifi.user7',
                    'email'    			=> 'nodifi.user7@nodifi.com.au',
                    'password' 			=> 'dG&Ot[2pNbNA',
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
                    'password' 			=> 'SwCm0ViInmE?',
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
                    'password' 			=> 'X1ODbCZY6[uH',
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
                    'password' 			=> 'E@0z>Ve0Y*%k',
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
                    'password' 			=> 'SwCm0ViInmE?',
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
                    'password' 			=> 'eP/6m`2Dye><',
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
                    'password' 			=> 'AfW~13cpxTYE',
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
                    'password' 			=> 'xHcRbXM~!@1R',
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
                    'password' 			=> 'ZR5XB6E7V?yx',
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
                    'password' 			=> 'q#w42S#6GX=z',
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
                    'password' 			=> 'T@Y&972{C-^g',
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
                    'password' 			=> '1]a13ON*1^8]',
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
                    'password' 			=> 'SBbsD)8*TyfU',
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
                    'password' 			=> 'Dx:&k]T]5GGh',
                        'roles'				=> ['5-1'],
                        'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nodifi'],
                ],

                // nucleus

                [
                    'active'			=> '1',
                    'username' 			=> 'nucleus.user1',
                    'email'    			=> 'nucleus.user1@nodifi.com.au',
                    'password' 			=> '4IHS-%9&X@HX',
                    'roles'				=> ['5-1'], // user
                    'user_settings'		=> [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                    'groups'			=> $groupIds['nucleus'],
                    
                ],

                // valid bid user in SF
                [
                    'active'			=> '1',
                    'username' 			=> 'bidbroker.064940',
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
                    'groups'			=> $groupIds['loanmarket'],
                    
                ],

            ];
        }
    }
}
