<?php

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FLEX1_6477Seeder extends Seeder
{
    private $groups = [];

    private $usersClass;
    private $users = [];

    /**
     * !! This seeder is ONLY TEST data for said flex feature
     *
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->createGroups();

        $this->usersClass = Resources::getClass('users');
        $this->createUsers();

        $this->addGroupsToUsers();
    }

    private function createGroups() {

        $groups = Resources::getClass('groups');

        $this->groups['g1'] = $groups::updateOrCreate([
            'name' => 'SF - Group 1',
            'group_type' => 'Business Group',
        ],[
            'can_own_applications' => 1
        ]);

        $this->groups['g2'] = $groups::updateOrCreate([
            'name' => 'SF - Group 2',
            'group_type' => 'Organisation',
        ],[
            'can_own_applications' => 1
        ]);

        for($idx = 3; $idx <= 6; $idx++)
        {
            $this->groups["g$idx"] = $groups::updateOrCreate([
                'name' => "SF - Group $idx",
                'group_type' => 'Site',
            ],[
                'can_own_applications' => 1
            ]);
        }
    }

    private function createUsers() {
        $this->makeTenantAppManagerUser();
        $this->makeGroupAppManagerUser();
        $this->makeIntroducerUser();
        $this->makeSupportUser();
        $this->makeIntroducerSupportUser();
    }

    private function addGroupsToUsers() {

        $this->users['u1']->groups()->syncWithoutDetaching([
            $this->groups['g3']->id,
            $this->groups['g4']->id,
            $this->groups['g5']->id,
        ]);

        $this->users['u2']->groups()->syncWithoutDetaching([
            $this->groups['g4']->id,
            $this->groups['g5']->id,
            $this->groups['g6']->id,
        ]);

        $this->users['u4']->groups()->syncWithoutDetaching([
            $this->groups['g2']->id,
            $this->groups['g4']->id,
        ]);

        $this->users['u5']->groups()->syncWithoutDetaching([
            $this->groups['g1']->id,
            $this->groups['g5']->id,
        ]);
    }

    protected function makeIntroducerUser($username = 'sf_introducer') {

        $user = $this->usersClass::updateOrCreate([
            'active' => 1,
            'username' => $username,
            'email' => "$username@email.com"
        ], ['password' => Hash::make('s3crEt')]);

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

        $this->users['u2'] = $user;
    }

    protected function makeSupportUser($username = 'sf_support') {

        $user = $this->usersClass::updateOrCreate([
            'active' => 1,
            'username' => $username,
            'email' => "$username@email.com"
        ], ['password' => Hash::make('s3crEt')]);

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

        $this->users['u4'] = $user;
    }

    protected function makeIntroducerSupportUser($username = 'sf_introducer_support') {

        $user = $this->usersClass::updateOrCreate([
            'active' => 1,
            'username' => $username,
            'email' => "$username@email.com"
        ], ['password' => Hash::make('s3crEt')]);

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

        $this->users['u5'] = $user;
    }

    protected function makeGroupAppManagerUser($username = 'sf_gam') {

        $user = $this->usersClass::updateOrCreate([
            'active' => 1,
            'username' => $username,
            'email' => "$username@email.com"
        ], ['password' => Hash::make('s3crEt')]);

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

        $this->users['u1'] = $user;
    }

    protected function makeTenantAppManagerUser() {
        $user = $this->usersClass::updateOrCreate([
            'active' => 1,
            'username' => 'sf_tenant_app_manager',
            'email' => 'tenant_app_manager@email.com'
        ], ['password' => Hash::make('s3crEt')]);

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

        $this->users['u3'] = $user;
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
