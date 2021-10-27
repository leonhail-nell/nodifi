<?php

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FLEX1_6477Seeder extends Seeder
{
    protected $users;
    protected $userRecords = [];
    protected $tenantAppManager;
    protected $groupAppManager;

    /**
     * !! This seeder is ONLY TEST data for said flex feature
     *
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->users = Resources::getClass('users');

        $this->tenantAppManager = $this->makeTenantAppManagerUser();
        $this->groupAppManager = $this->makeGroupAppManagerUser("sf_group_app_manager");

        $this->makeGroupAndAssignUsers(1);
        $this->makeGroupAndAssignUsers(2);
    }

    protected function makeGroupAndAssignUsers(Int $groupSet) {

        $users = [];

        $users[] = $this->makeIntroducerUser("sf_introducer_$groupSet");
        $users[] = $this->makeSupportUser("sf_support_$groupSet");
        $users[] = $this->makeIntroducerSupportUser("sf_introducer_support_$groupSet");
        $users[] = $this->makeGroupAppManagerUser("sf_group_app_manager_$groupSet");

        $group = Resources::getClass('groups')::updateOrCreate(
            [
                'name' => "SF GROUP $groupSet",
                'slug' => "sf-group-$groupSet",
            ],[
                'group_type' => 'Organisation',
                'can_own_applications' => 1
            ]
        );

        foreach($users as $user) {
            $user->groups()->syncWithoutDetaching($group->id);
        }

        $this->tenantAppManager->groups()->syncWithoutDetaching($group->id);
        $this->groupAppManager->groups()->syncWithoutDetaching($group->id);
    }

    protected function makeIntroducerUser($username) {

        $user = $this->users::updateOrCreate([
            'active' => 1,
            'username' => $username,
            'email' => "$username@email.com"
        ], ['password' => Hash::make('1929Introducer')]);

        $user->roles()->sync(['5-1']);

        $this->addUserSetting($user, [
            'b2b'                                     => 1,
            'can_submit_app_own'                      => 1,
            'can_submit_app_others'                   => 0,
            'can_select_app_owner_own'                => 1,
            'can_select_app_owner_others'             => 0,
            'attach_to_users_on_applications_created' => 0,
            'attach_to_users_on_applications_updated' => 0,
        ]);

        return $user;
    }

    protected function makeSupportUser($username) {

        $user = $this->users::updateOrCreate([
            'active' => 1,
            'username' => $username,
            'email' => "$username@email.com"
        ], ['password' => Hash::make('1929Support')]);

        $user->roles()->sync(['5-1', '4-1']);

        $this->addUserSetting($user, [
            'b2b'                                     => 1,
            'can_submit_app_own'                      => 0,
            'can_submit_app_others'                   => 1,
            'can_select_app_owner_own'                => 0,
            'can_select_app_owner_others'             => 1,
            'attach_to_users_on_applications_created' => 1,
            'attach_to_users_on_applications_updated' => 1,
        ]);

        return $user;
    }

    protected function makeIntroducerSupportUser($username) {

        $user = $this->users::updateOrCreate([
            'active' => 1,
            'username' => $username,
            'email' => "$username@email.com"
        ], ['password' => Hash::make('1929IntroducerSupport')]);

        $user->roles()->sync(['5-1', '4-1']);

        $this->addUserSetting($user, [
            'b2b'                                     => 1,
            'can_submit_app_own'                      => 1,
            'can_submit_app_others'                   => 1,
            'can_select_app_owner_own'                => 1,
            'can_select_app_owner_others'             => 1,
            'attach_to_users_on_applications_created' => 1,
            'attach_to_users_on_applications_updated' => 1,
        ]);

        return $user;
    }

    protected function makeGroupAppManagerUser($username) {

        $user = $this->users::updateOrCreate([
            'active' => 1,
            'username' => $username,
            'email' => "$username@email.com"
        ], ['password' => Hash::make('1929GroupAppManager')]);

        $user->roles()->sync(['5-1', '4-1']);

        $this->addUserSetting($user, [
            'b2b'                                     => 1,
            'can_submit_app_own'                      => 1,
            'can_submit_app_others'                   => 0,
            'can_select_app_owner_own'                => 1,
            'can_select_app_owner_others'             => 1,
            'attach_to_users_on_applications_created' => 0,
            'attach_to_users_on_applications_updated' => 0,
        ]);

        return $user;
    }

    protected function makeTenantAppManagerUser() {
        $user = $this->users::updateOrCreate([
            'active' => 1,
            'username' => 'sf_tenant_app_manager',
            'email' => 'tenant_app_manager@email.com'
        ], ['password' => Hash::make('1929TenantAppManager')]);

        $user->roles()->sync(['5-1', '2-1']);

        $this->addUserSetting($user, [
            'b2b'                                     => 1,
            'can_submit_app_own'                      => 1,
            'can_submit_app_others'                   => 1,
            'can_select_app_owner_own'                => 1,
            'can_select_app_owner_others'             => 1,
            'attach_to_users_on_applications_created' => 0,
            'attach_to_users_on_applications_updated' => 0,
        ]);

        return $user;
    }

    protected function addUserSetting($user, $data) {
        $user->userSetting()->updateOrCreate(
            [
                'settingable_id'   => $user->id,
                'settingable_type' => 'users'
            ], $data
        );
    }
}
