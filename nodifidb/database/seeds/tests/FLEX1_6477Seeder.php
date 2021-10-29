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
        $this->relateParentChildrenGroups();

        $this->usersClass = Resources::getClass('users');
        $this->createUsers();

        $this->addGroupsToUsers();
    }

    private function createGroups() {

        $groups = Resources::getClass('groups');

        $_addSlug = function($group) {
            $group->slug = $group->id + 100000;
            $group->save();
        };

        $this->groups['g1'] = $groups::updateOrCreate([
            'name' => 'SF - Group 1',
            'group_type' => 'Business Group',
        ],[
            'can_own_applications' => 0
        ]);
        $_addSlug($this->groups['g1']);

        $this->groups['g2'] = $groups::updateOrCreate([
            'name' => 'SF - Group 2',
            'group_type' => 'Organisation',
        ],[
            'can_own_applications' => 0
        ]);
        $_addSlug($this->groups['g2']);

        $this->groups['g3'] = $groups::updateOrCreate([
            'name' => 'SF - Group 3',
            'group_type' => 'Business Group',
        ],[
            'can_own_applications' => 0
        ]);
        $_addSlug($this->groups['g3']);

        for($idx = 4; $idx <= 7; $idx++)
        {
            $this->groups["g$idx"] = $groups::updateOrCreate([
                'name' => "SF - Group $idx",
                'group_type' => 'Site',
            ],[
                'can_own_applications' => 1
            ]);
            $_addSlug($this->groups["g$idx"]);
        }
    }

    private function createUsers() {

        $this->users['u1'] = $this->makeTenantAppManagerUser();

        $this->users['u2'] = $this->makeGroupAppManagerUser('sf_gam1');
        $this->users['u3'] = $this->makeGroupAppManagerUser('sf_gam2');

        $this->users['u4'] = $this->makeIntroducerUser('sf_introducer1');
        $this->users['u7'] = $this->makeIntroducerUser('sf_introducer2');

        $this->users['u6'] = $this->makeSupportUser();

        $this->users['u5'] = $this->makeIntroducerSupportUser();
    }

    private function addGroupsToUsers() {

        $this->users['u2']->groups()->syncWithoutDetaching([
            $this->groups['g1']->id,
            $this->groups['g2']->id,
            $this->groups['g3']->id,
            $this->groups['g4']->id,
            $this->groups['g5']->id,
            $this->groups['g6']->id,
            $this->groups['g7']->id,
        ]);

        $this->users['u3']->groups()->syncWithoutDetaching([
            $this->groups['g3']->id,
            $this->groups['g4']->id,
            $this->groups['g5']->id,
            $this->groups['g6']->id,
        ]);

        $this->users['u4']->groups()->syncWithoutDetaching([
            $this->groups['g2']->id,
            $this->groups['g5']->id,
            $this->groups['g6']->id,
            $this->groups['g7']->id,
        ]);

        $this->users['u5']->groups()->syncWithoutDetaching([
            $this->groups['g2']->id,
            $this->groups['g6']->id,
        ]);

        $this->users['u6']->groups()->syncWithoutDetaching([
            $this->groups['g2']->id,
            $this->groups['g5']->id,
        ]);

        $this->users['u7']->groups()->syncWithoutDetaching([
            $this->groups['g2']->id,
            $this->groups['g4']->id,
            $this->groups['g5']->id,
        ]);
    }

    private function relateParentChildrenGroups() {

        $_associateParent = function($parent, $child) {
            $this->groups[$child]->parent()->associate($this->groups[$parent])->save();
        };

        $_associateParent('g1', 'g2');
        $_associateParent('g2', 'g3');
        $_associateParent('g3', 'g4');
        $_associateParent('g3', 'g5');
        $_associateParent('g3', 'g6');
        $_associateParent('g2', 'g7');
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

        return $user;
    }

    protected function makeSupportUser($username = 'sf_support') {

        $user = $this->usersClass::updateOrCreate([
            'active' => 1,
            'username' => $username,
            'email' => "$username@email.com"
        ], ['password' => Hash::make('s3crEt')]);

        $user->roles()->sync(['5-1', '4-4']);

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

    protected function makeIntroducerSupportUser($username = 'sf_introducer_support') {

        $user = $this->usersClass::updateOrCreate([
            'active' => 1,
            'username' => $username,
            'email' => "$username@email.com"
        ], ['password' => Hash::make('s3crEt')]);

        $user->roles()->sync(['5-1', '4-4']);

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

        return $user;
    }

    protected function makeTenantAppManagerUser() {
        $user = $this->usersClass::updateOrCreate([
            'active' => 1,
            'username' => 'sf_tam',
            'email' => 'tam@email.com'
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

/*
-- TEST QUERY
select
    u.username as 'username',
    's3crEt' as 'password',
    group_concat(DISTINCT r.name SEPARATOR ' | ') as 'roles',
    group_concat(DISTINCT g.name SEPARATOR ' | ') as 'groups',
    us.can_submit_app_own,
    us.can_submit_app_others,
    us.can_select_app_owner_own,
    us.can_select_app_owner_others,
    us.attach_to_users_on_applications_created,
    us.attach_to_users_on_applications_updated
from users u
inner join role_user ru
    on u.id = ru.user_id
inner join roles r
    on ru.role_id = r.id
inner join group_user gu
    on u.id = gu.user_id
inner join groups g
    on gu.group_id = g.id
inner join user_settings us
    on u.id = us.settingable_id
    and us.settingable_type = 'users'
where u.username like 'sf_%'
group by
    u.username,
    us.can_submit_app_own,
    us.can_submit_app_others,
    us.can_select_app_owner_own,
    us.can_select_app_owner_others,
    us.attach_to_users_on_applications_created,
    us.attach_to_users_on_applications_updated
*/
