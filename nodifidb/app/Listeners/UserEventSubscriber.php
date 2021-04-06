<?php

namespace App\Listeners;

use App\Events\User\Registered;
use App\Http\Controllers\EventLogController;

class UserEventSubscriber
{

    public function log($event)
    {
        $eventLog = new EventLogController();
        $eventLog->create($event, $event->eventName);
    }

    /**
     * note:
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

        // default
        $registeredRole = '5-1';

        $user->roles()->syncWithoutDetaching([$registeredRole]);
    }

    public function addDefaultSetting($event)
    {
        $user = $event->user;

        // default
        $setting = [
            'bid' => 0,
            'b2b' => 0,
        ];

        $user->userSetting()->create($setting);
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(
            Registered::class,
            UserEventSubscriber::class . '@addDefaultRole'
        );

        $events->listen(
            Registered::class,
            UserEventSubscriber::class . '@addDefaultSetting'
        );
    }
}
