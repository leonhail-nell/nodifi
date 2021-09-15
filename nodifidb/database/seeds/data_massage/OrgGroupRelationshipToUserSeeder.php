<?php

use Illuminate\Database\Seeder;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\User;

class OrgGroupRelationshipToUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // * B2C Users
        $this->removeB2CUsersOrg();
        $this->removeB2CUsersGroup();

        // * B2B Users - temporary removed.
        // $this->relateB2BUsersOrg();
        // $this->relateB2BUsersGroup();

        // $this->relateGroupOneToOrgOne();

        // $this->relateAllAppsToGroupOne();
    }

    private function getB2CUsers()
    {
        return User::whereHas('userSetting', function ($query) {
            $query->where('b2b', 0);
        })->get();
    }

    private function getB2BUsers()
    {
        return User::whereHas('userSetting', function ($query) {
            $query->where('b2b', 1);
        })->get();
    }

    private function removeB2CUsersOrg()
    {
        $b2cUsers = $this->getB2CUsers();

        foreach ($b2cUsers as $b2cUser) {
            if ($b2cUser->organisation()->exists()) {
                $b2cUser->organisation_id = null;
                $b2cUser->save();
            } else {
                continue;
            }
        }

        return;
    }

    private function removeB2CUsersGroup()
    {
        $b2cUsers = $this->getB2CUsers();

        foreach ($b2cUsers as $b2cUser) {
            if ($b2cUser->groups()->exists()) {
                $b2cUser->groups()->detach();
            } else {
                continue;
            }
        }

        return;
    }

    private function relateB2BUsersOrg()
    {
        $b2bUsers = $this->getB2BUsers();

        foreach ($b2bUsers as $b2bUser) {
            $b2bUser->organisation_id = 1;
            $b2bUser->save();
        }

        return;
    }

    private function relateB2BUsersGroup()
    {
        $b2bUsers = $this->getB2BUsers();

        foreach ($b2bUsers as $b2bUser) {
            if ($b2bUser->groups()->exists()) {
                $b2bUser->groups()->sync([1]); //group id 1
            } else {
                continue;
            }
        }

        return;
    }

    private function relateGroupOneToOrgOne()
    {
        $groupOne = Group::find(1);

        if ($groupOne->organisation()->exists()) {
            $groupOne->organisation_id = 1;
            $groupOne->save();
        }
    }

    private function relateAllAppsToGroupOne()
    {
        $apps = Application::all();

        foreach ($apps as $app) {
            $app->group_id = 1;
            $app->save();
        }
    }
}