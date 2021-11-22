<?php

use Illuminate\Database\Seeder;
use App\User;

class FLEX6790IntroducerPatch extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * The seeder finds all introducers (b2b users with 1 and only 1 role which is id “5-1” e.g. registered)
     * then sets their user settings to these values:
     * 
     * "can-submit-app-own": 1,
     * "can-submit-app-others": 0,
     * "can-select-app-owner-own": 1,
     * "can-select-app-owner-others": 0,
     * "attach-to-users-on-applications-created": 0,
     * "attach-to-users-on-applications-updated": 0
     *
     * @return void
     */
    public function run()
    {
        $users = User::whereHas('userSetting', function($q) { // where
            $q->where('b2b', 1);
        })->whereHas('roles', function($q) { // and
            $q->where('id', "5-1"); // has role 5-1
        })->whereDoesntHave('roles', function($q) { // and does not have any other role...
            $q->where('id', ["1-1"]);
        })->whereDoesntHave('roles', function($q) { // ...
            $q->where('id', ["2-1"]);
        })->whereDoesntHave('roles', function($q) { // ...
            $q->where('id', ["2-2"]);
        })->whereDoesntHave('roles', function($q) { // ...
            $q->where('id', ["2-3"]);
        })->whereDoesntHave('roles', function($q) { // ...
            $q->where('id', ["4-1"]);
        })->whereDoesntHave('roles', function($q) { // ...
            $q->where('id', ["4-2"]);
        })->whereDoesntHave('roles', function($q) { // ...
            $q->where('id', ["4-3"]);
        })->whereDoesntHave('roles', function($q) { // ...
            $q->where('id', ["4-4"]);
        })->whereDoesntHave('roles', function($q) { // ...
            $q->where('id', ["5-2"]);
        })->whereDoesntHave('roles', function($q) { // ...
            $q->where('id', ["5-3"]);
        })->whereDoesntHave('roles', function($q) { // ... last role it does not have
            $q->where('id', ["6-1"]);
        })->get();
        
        $count=0;

        $users->each(function ($user) use (&$count) {
            
            $usBefore = $user->userSetting()->select(
                'can_submit_app_own', 
                'can_submit_app_others', 
                'can_select_app_owner_own',
                'can_select_app_owner_others',
                'attach_to_users_on_applications_created',
                'attach_to_users_on_applications_updated'
            )->get()->toArray();

            $usUpdate = $user->userSetting()->update(array(
                'can_submit_app_own' => 1, 
                'can_submit_app_others' => 0, 
                'can_select_app_owner_own' => 1,
                'can_select_app_owner_others' => 0,
                'attach_to_users_on_applications_created' => 0,
                'attach_to_users_on_applications_updated' => 0
            ));

            $usAfter = $user->userSetting()->select(
                'can_submit_app_own', 
                'can_submit_app_others', 
                'can_select_app_owner_own',
                'can_select_app_owner_others',
                'attach_to_users_on_applications_created',
                'attach_to_users_on_applications_updated'
            )->get()->toArray();

            $this->command->info(
                $count++." - ".
                "u.id: ".$user->id.". "
                .$usBefore[0]['can_submit_app_own']." -> ".$usAfter[0]['can_submit_app_own'].", "
                .$usBefore[0]['can_submit_app_others']." -> ".$usAfter[0]['can_submit_app_others'].", "
                .$usBefore[0]['can_select_app_owner_own']." -> ".$usAfter[0]['can_select_app_owner_own'].", "
                .$usBefore[0]['can_select_app_owner_others']." -> ".$usAfter[0]['can_select_app_owner_others'].", "
                .$usBefore[0]['attach_to_users_on_applications_created']." -> ".$usAfter[0]['attach_to_users_on_applications_created'].", "
                .$usBefore[0]['attach_to_users_on_applications_updated']." -> ".$usAfter[0]['attach_to_users_on_applications_updated']
            );
        });

        $this->command->info($users->count()." users updated.");

    }
}
