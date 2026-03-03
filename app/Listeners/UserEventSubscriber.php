<?php

namespace App\Listeners;

use App\Events\Application\Invited;
use Illuminate\Events\Dispatcher;

class UserEventSubscriber
{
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

    /**
     * Register the listeners for the subscriber.
     */
    public function subscribe(Dispatcher $events)
    {
        $events->listen(Invited::class, [self::class, 'addDefaultRole']);
        $events->listen(Invited::class, [self::class, 'addDefaultSetting']);
    }
}
