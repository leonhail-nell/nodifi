<?php

namespace Database\Seeders\Tenant\Demo;

use Database\Seeders\Tenant\UserSeeder;

class UsersTableSeeder extends UserSeeder
{
    protected function data(): array
    {
        /**
         * Groups.
         *
         * Get the group ids via gorup slug, so we can relate users to those groups e.g.
         * to relate a user to the 'nodifi' group:
         *
         * [
         *     // ...
         *    'groups'    => $groupIds['nodifi'],
         * ]
         *
         * If the group slugs passed to getIdsForGroupDependencies are not found, an error will be thrown
         */
        $groupIds = $this->getIdsForGroupDependencies([
            'demo-1',
            'demo-2',
            'demo-3',
        ]);

        /*
         * note:
         * * Please ALWAYS ADD 'registered' role (5-1) to a new user.
         * * Roles that are here replace the existing roles the user already has if the seeder is re-run
         */

        return [
            [
                'active' => '1',
                'username' => 'nodifidata.user1',
                'email' => 'nodifidata.user1@nodifi.com.au',
                'password' => '7~zT@t*_ImAK',
                'roles' => ['5-1', '1-1'], // admin
                'user_settings' => [
                    'bid' => 0,
                    'b2b' => 1,
                    'can_submit_app_own' => 1,
                    'can_submit_app_others' => 1,
                    'can_select_app_owner_own' => 1,
                    'can_select_app_owner_others' => 1,
                    'attach_to_users_on_applications_created' => 0,
                    'attach_to_users_on_applications_updated' => 0,
                ],
            ],
            [
                'active' => '1',
                'username' => 'salesforce.user1',
                'email' => 'salesforce.user1@nodifi.com.au',
                'password' => '7~zT@t*_ImAK',
                'roles' => ['5-1', '1-1'], // admin
                'user_settings' => [
                    'bid' => 0,
                    'b2b' => 1,
                ],
            ],
            // internal admin users (for our developers)
            [
                'active' => '1',
                'username' => 'developer',
                'email' => 'developer@nodifi.com.au',
                'password' => 'vpj(S.Dbzjg[W4o',
                'roles' => ['5-1', '1-1'], // admin
                'user_settings' => [
                    'bid' => 0,
                    'b2b' => 1,
                    'assister' => 1,
                    'can_submit_app_own' => 1,
                    'can_submit_app_others' => 1,
                    'can_select_app_owner_own' => 1,
                    'can_select_app_owner_others' => 1,
                    'attach_to_users_on_applications_created' => 1,
                    'attach_to_users_on_applications_updated' => 1,
                    'can_select_app_commercial_funding' => 1,
                    'can_select_app_commercial_asset' => 1,
                    'can_select_app_consumer_personal' => 1,
                    'can_select_app_consumer_asset' => 1,
                    'can_select_scenario' => 1,
                    'can_select_tnf' => 1,
                    'can_select_quote' => 1,
                    'can_select_application' => 1,
                    'can_select_app_inspector' => 1,
                    'can_select_integrations' => 1,
                    'asset_broker' => 1,
                ],
                'groups' => $groupIds['demo-1'],
            ],
            [
                'active' => '1',
                'username' => 'tenant_app_manager',
                'email' => 'app_manager@tenant.com',
                'password' => 'hrHULwvmg*y0',
                'roles' => ['2-1', '5-1'], // tenant-app-manager
                'user_settings' => [
                    'bid' => 0,
                    'b2b' => 1,
                    'can_submit_app_own' => 1,
                    'can_submit_app_others' => 1,
                    'can_select_app_owner_own' => 1,
                    'can_select_app_owner_others' => 1,
                    'attach_to_users_on_applications_created' => 0,
                    'attach_to_users_on_applications_updated' => 0,
                ],
            ],
            [
                'active' => '1',
                'username' => 'group_app_manager_1',
                'email' => 'group.app.manager.1@nodifi.com.au',
                'password' => '9OzVa9*+hR0r',
                'roles' => ['5-1', '4-1'],
                'user_settings' => [
                    'bid' => 0,
                    'b2b' => 1,
                    'assister' => 0,
                    'can_submit_app_own' => 1,
                    'can_submit_app_others' => 1,
                    'can_select_app_owner_own' => 1,
                    'can_select_app_owner_others' => 1,
                    'attach_to_users_on_applications_created' => 0,
                    'attach_to_users_on_applications_updated' => 0,
                ],
                'groups' => $groupIds['demo-1'],
            ],
            [
                'active' => '1',
                'username' => 'group_app_manager_2',
                'email' => 'group.app.manager.2.@nodifi.com.au',
                'password' => '9OzVa9*+hR0r',
                'roles' => ['5-1', '4-1'],
                'user_settings' => [
                    'bid' => 0,
                    'b2b' => 1,
                    'assister' => 0,
                    'can_submit_app_own' => 1,
                    'can_submit_app_others' => 1,
                    'can_select_app_owner_own' => 1,
                    'can_select_app_owner_others' => 1,
                    'attach_to_users_on_applications_created' => 0,
                    'attach_to_users_on_applications_updated' => 0,
                ],
                'groups' => $groupIds['demo-1'],
            ],
            [
                'active' => '1',
                'username' => 'group_app_manager_3',
                'email' => 'group.app.manager.3@nodifi.com.au',
                'password' => '9OzVa9*+hR0r',
                'roles' => ['5-1', '4-1'],
                'user_settings' => [
                    'bid' => 0,
                    'b2b' => 1,
                    'assister' => 0,
                    'can_submit_app_own' => 1,
                    'can_submit_app_others' => 1,
                    'can_select_app_owner_own' => 1,
                    'can_select_app_owner_others' => 1,
                    'attach_to_users_on_applications_created' => 0,
                    'attach_to_users_on_applications_updated' => 0,
                ],
                'groups' => $groupIds['demo-1'],
            ],
            [
                'active' => '1',
                'username' => 'chris.sims',
                'email' => 'chris.sims@lmg.broker',
                'password' => 'lei3cah3eici5aiNgi1ahZioJ1iec8ol',
                'roles' => ['5-1', '1-1'],
                'user_settings' => [
                    'bid' => 0,
                    'b2b' => 1,
                    'assister' => 1,
                    'can_submit_app_own' => 1,
                    'can_submit_app_others' => 1,
                    'can_select_app_owner_own' => 1,
                    'can_select_app_owner_others' => 1,
                    'attach_to_users_on_applications_created' => 1,
                    'attach_to_users_on_applications_updated' => 1,
                    'can_select_app_commercial_funding' => 1,
                    'can_select_app_commercial_asset' => 1,
                    'can_select_app_consumer_personal' => 1,
                    'can_select_app_consumer_asset' => 1,
                    'can_select_scenario' => 1,
                    'can_select_tnf' => 1,
                    'can_select_quote' => 1,
                    'can_select_application' => 1,
                    'can_select_app_inspector' => 1,
                    'can_select_integrations' => 1,
                    'asset_broker' => 1,
                ],
                'groups' => $groupIds['demo-1'],
            ],
        ];
    }
}
