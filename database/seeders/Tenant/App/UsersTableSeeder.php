<?php

namespace Database\Seeders\Tenant\App;

use App\Http\Helpers\TenantUserHelpers;
use Database\Seeders\Tenant\UserSeeder;
use Faker\Factory;

class UsersTableSeeder extends UserSeeder
{
    protected function data(): array
    {
        if (app()->isProduction()) {
            return [
                [
                    'active' => '1',
                    'username' => 'admin.developer',
                    'email' => 'admin.developer@nodifi.com.au',
                    'password' => TenantUserHelpers::randomPassword(),
                    'roles' => ['5-1', '1-1'], // admin
                    'user_settings' => [
                        'bid' => 0,
                        'b2b' => 1,
                    ],
                ],
            ];
        } else {
            $faker = Factory::create();

            /**
             * Groups.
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
                'lmg',
                'lmg-asset-finance',
                'agile-finance-co',
                'test-finance',
            ]);

            /*
             * note:
             * * Please ALWAYS ADD 'registered' role (5-1) to a new user.
             * * Roles that are here replace the existing roles the user already has if the seeder is re-run
             */

            return [
                [
                    'active' => '1',
                    'first_name' => 'Nodifi',
                    'last_name' => 'Data',
                    'phone' => $faker->e164PhoneNumber(),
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
                    'first_name' => 'Nodifi',
                    'last_name' => 'Developer',
                    'username' => 'developer',
                    'phone' => $faker->e164PhoneNumber(),
                    'email' => 'developer@nodifi.com.au',
                    'password' => 'eeteeleex4zaiyoexeisiethieweC3po',
                    'roles' => ['5-1', '1-1'], // admin
                    'user_settings' => [
                        'bid' => 0,
                        'b2b' => 1,
                        'assister' => 1,
                        'can_submit_app_own' => 1,
                        'can_submit_app_others' => 1,
                        'can_select_app_owner_own' => 1,
                        'can_select_app_owner_others' => 1,
                        'attach_to_users_on_applications_created' => 0,
                        'attach_to_users_on_applications_updated' => 0,
                    ],
                    'groups' => [$groupIds['lmg-asset-finance']],
                    'default_group_id' => $groupIds['lmg-asset-finance'],
                ],
                [
                    'active' => '1',
                    'first_name' => 'Chris',
                    'last_name' => 'Sims',
                    'phone' => $faker->e164PhoneNumber(),
                    'username' => 'chris.sims',
                    'email' => 'chris.sims@lmg.broker',
                    'password' => 'eeteeleex4zaiyoexeisiethieweC3po',
                    'roles' => ['5-1', '1-1'], // admin
                    'user_settings' => [
                        'bid' => 0,
                        'b2b' => 1,
                        'assister' => 1,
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
                    'first_name' => 'Elliot',
                    'last_name' => 'Bloem',
                    'phone' => $faker->e164PhoneNumber(),
                    'username' => 'elliot.bloem',
                    'email' => 'elliot.bloem@lmg.broker',
                    'password' => 'eeteeleex4zaiyoexeisiethieweC3po',
                    'roles' => ['5-1', '1-1'], // admin
                    'user_settings' => [
                        'bid' => 0,
                        'b2b' => 1,
                        'assister' => 1,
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
                    'first_name' => 'Sam',
                    'last_name' => 'Greenwood',
                    'phone' => $faker->e164PhoneNumber(),
                    'username' => 'sam.greenwood',
                    'email' => 'sam.greenwood@lmg.broker',
                    'password' => 'eeteeleex4zaiyoexeisiethieweC3po',
                    'roles' => ['5-1', '1-1'], // admin
                    'user_settings' => [
                        'bid' => 0,
                        'b2b' => 1,
                        'assister' => 1,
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
                    'first_name' => 'Jordan',
                    'last_name' => 'Mutton',
                    'phone' => $faker->e164PhoneNumber(),
                    'username' => 'jordan.mutton',
                    'email' => 'jordan.mutton@lmg.broker',
                    'password' => 'eeteeleex4zaiyoexeisiethieweC3po',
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
                        'can_execute_referral_hub_agreement' => 1,
                    ],
                    'default_group_id' => $groupIds['lmg-asset-finance'],
                    'groups' => [$groupIds['lmg-asset-finance']],
                ],
                [
                    'active' => '1',
                    'first_name' => 'Hub',
                    'last_name' => 'Owner',
                    'phone' => $faker->e164PhoneNumber(),
                    'username' => 'hub.owner',
                    'email' => 'hub.owner@agile.finance',
                    'password' => 'eeteeleex4zaiyoexeisiethieweC3po',
                    'roles' => ['5-1', '4-2'],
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
                        'can_execute_referral_hub_agreement' => 1,
                    ],
                    'default_group_id' => $groupIds['agile-finance-co'],
                    'groups' => [$groupIds['agile-finance-co']],
                ],
                [
                    'active' => '1',
                    'first_name' => 'Francis',
                    'last_name' => 'Ycoy',
                    'phone' => $faker->e164PhoneNumber(),
                    'username' => 'francis.ycoy',
                    'email' => 'francis.ycoy@lmg.broker',
                    'password' => 'eeteeleex4zaiyoexeisiethieweC3po',
                    'roles' => ['5-1'],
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
                    'default_group_id' => $groupIds['test-finance'],
                    'groups' => [$groupIds['lmg-asset-finance']],
                ],
                [
                    'active' => '1',
                    'username' => 'app.user1',
                    'email' => 'app.user1@lmg.broker',
                    'password' => 'eeteeleex4zaiyoexeisiethieweC3po',
                    'roles' => ['4-1', '5-1'], // group-app-manager
                    'user_settings' => [
                        'bid' => 1,
                        'b2b' => 1,
                        'can_execute_referral_hub_agreement' => 1,
                    ],
                    'default_group_id' => $groupIds['test-finance'],
                    'groups' => [$groupIds['test-finance']],
                ],
                [
                    'active' => '1',
                    'username' => 'app.user2',
                    'email' => 'app.user2@lmg.broker',
                    'password' => 'eeteeleex4zaiyoexeisiethieweC3po',
                    'roles' => ['5-1'], // registered
                    'user_settings' => [
                        'bid' => 1,
                        'b2b' => 1,
                    ],
                    'default_group_id' => $groupIds['test-finance'],
                    'groups' => [$groupIds['test-finance']],
                ],
                [
                    'active' => '1',
                    'username' => 'bidbroker.user1',
                    'email' => 'bidbroker@lmg.broker',
                    'password' => 'ahGhahgoFuyohf4xiephieve',
                    'roles' => ['5-1'], // registered
                    'user_settings' => [
                        'bid' => 1,
                        'b2b' => 1,
                        'can_submit_app_own' => 1,
                        'can_submit_app_others' => 0,
                        'can_select_app_owner_own' => 1,
                        'can_select_app_owner_others' => 0,
                        'attach_to_users_on_applications_created' => 0,
                        'attach_to_users_on_applications_updated' => 0,
                    ],
                ],
            ];
        }
    }
}
