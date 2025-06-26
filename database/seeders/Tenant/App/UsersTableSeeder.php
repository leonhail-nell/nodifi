<?php

namespace Database\Seeders\Tenant\App;

use Database\Seeders\Tenant\UserSeeder;
use Faker\Factory;

class UsersTableSeeder extends UserSeeder
{
    protected function data(): array
    {
        if (! app()->isProduction()) {
            $faker = Factory::create();

            $groupIds = $this->getIdsForGroupDependencies([
                'lmgaf',
                'ultimo-finance',
                'ultimo-accounting',
                'nodifi',
                'sadauskas-lending',
            ]);

            return [
                [
                    'active' => '1',
                    'first_name' => 'Nodifi',
                    'last_name' => 'Developer',
                    'username' => 'developer',
                    'phone' => $faker->e164PhoneNumber(),
                    'email' => 'developer@nodifi.com.au',
                    'password' => 'aengie7ure8aeQuiuCix4noojoo1isha!',
                    'roles' => ['5-1', '1-1'], // admin
                    'user_settings' => $this->userSettings(),
                    'groups' => [$groupIds['nodifi']],
                    'default_group_id' => $groupIds['nodifi'],
                ],
                [
                    'active' => '1',
                    'first_name' => 'Larry',
                    'last_name' => 'Node',
                    'username' => 'larry@lmg.broker',
                    'phone' => $faker->e164PhoneNumber(),
                    'email' => 'larry@lmg.broker',
                    'password' => 'aengie7ure8aeQuiuCix4noojoo1isha!',
                    'roles' => ['5-1', '4-1'], // gam
                    'user_settings' => $this->userSettings(),
                    'groups' => [$groupIds['lmgaf']],
                    'default_group_id' => $groupIds['lmgaf'],
                ],
                [
                    'active' => '1',
                    'first_name' => 'John',
                    'last_name' => 'Ultimo',
                    'username' => 'john@ultimo.finance',
                    'phone' => $faker->e164PhoneNumber(),
                    'email' => 'john@ultimo.finance',
                    'password' => 'aengie7ure8aeQuiuCix4noojoo1isha!',
                    'roles' => ['5-1', '4-1'], // gam
                    'user_settings' => $this->userSettings(),
                    'groups' => [$groupIds['ultimo-finance']],
                    'default_group_id' => $groupIds['ultimo-finance'],
                    'mycrm_id' => 8110061,
                ],
                [
                    'active' => '1',
                    'first_name' => 'Nick',
                    'last_name' => 'Ultimo',
                    'username' => 'nick@ultimo.accounting',
                    'phone' => $faker->e164PhoneNumber(),
                    'email' => 'nick@ultimo.accounting',
                    'password' => 'aengie7ure8aeQuiuCix4noojoo1isha!',
                    'roles' => ['5-1', '4-1'], // gam
                    'user_settings' => $this->userSettings(),
                    'groups' => [$groupIds['ultimo-accounting']],
                    'default_group_id' => $groupIds['ultimo-accounting'],
                ],
                [
                    'active' => '1',
                    'first_name' => 'Steven',
                    'last_name' => 'Sadauskas',
                    'username' => 'steven@sadauskas.lending',
                    'phone' => $faker->e164PhoneNumber(),
                    'email' => 'steven@sadauskas.lending',
                    'password' => 'aengie7ure8aeQuiuCix4noojoo1isha!',
                    'roles' => ['5-1', '4-1'], // gam
                    'user_settings' => $this->userSettings(),
                    'groups' => [$groupIds['sadauskas-lending']],
                    'default_group_id' => $groupIds['sadauskas-lending'],
                ],
            ];
        }
    }

    private function userSettings(array $overrides = []): array
    {
        return array_merge([
            'bid' => false,
            'b2b' => true,
            'assister' => true,
            'can_submit_app_own' => true,
            'can_submit_app_others' => true,
            'can_select_app_owner_own' => true,
            'can_select_app_owner_others' => true,
            'attach_to_users_on_applications_created' => true,
            'attach_to_users_on_applications_updated' => true,
            'can_select_app_commercial_funding' => true,
            'can_select_app_commercial_asset' => true,
            'can_select_app_consumer_personal' => true,
            'can_select_app_consumer_asset' => true,
            'can_select_scenario' => true,
            'can_select_tnf' => true,
            'can_select_quote' => true,
            'can_select_application' => true,
            'can_select_app_inspector' => true,
            'can_select_integrations' => true,
            'can_select_credit_papers' => true,
            'can_use_application_forms' => true,
            'can_execute_referral_hub_agreement' => true,
            'asset_broker' => true,
            'introducer' => true,
        ], $overrides);
    }
}
