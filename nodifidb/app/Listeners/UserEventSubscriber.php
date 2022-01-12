<?php

namespace App\Listeners;

use App\Events\Application\Invited;
use App\Events\User\Registered;
use App\Http\Controllers\EventLogController;
use Illuminate\Support\Facades\Auth;

class UserEventSubscriber
{
    public function log($event)
    {
        $eventLog = new EventLogController();
        $eventLog->create($event, $event->eventName);
    }

    /**
     * note:.
     *
     * * A user will always have a registered role.
     * * So this will assure that:
     *
     * * 1) If a user is updated and for any reason it's registered role is removed, this will just add it back.
     * * 2) If a user is created and it will always have a registered role
     */
    public function addDefaultRole($event)
    {
        $user = $event->user;

        if ($user->roles->find('5-1')) {
            return;
        } // a registered user role was provided in the api request or user already has a registered role

        // default
        $registeredRole = '5-1';

        $user->roles()->syncWithoutDetaching([$registeredRole]);
    }

    public function addDefaultSetting($event)
    {
        $user = $event->user;

        if ($user->userSetting) {
            return;
        } // a user-setting record was provided in api request

        // default
        $setting = [
            'bid' => 0,
            'b2b' => 0,
        ];

        $user->userSetting()->create($setting);
    }

    /*
        public function addDefaultPreference($event)
        {
            $user = $event->user;

            if ($user->preference) return; // a user preference record was provided in the api request

            $user->preference()->create([]);
        }
    */

    public function attachCreator($event)
    {
        $authUser = Auth::user();
        $user = $event->user;

        if (is_null($authUser) || $user->creator) {
            return;
        } // return if was created through eloquent or user already has creator

        $user->creator()->associate($authUser)->save();
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(Registered::class, self::class.'@addDefaultRole');
        $events->listen(Registered::class, self::class.'@addDefaultSetting');
        $events->listen(Registered::class, self::class.'@attachCreator');
        //$events->listen( Registered::class, self::class . '@addDefaultPreference' );

        $events->listen(Invited::class, self::class.'@addDefaultRole');
        $events->listen(Invited::class, self::class.'@addDefaultSetting');
    }
}
