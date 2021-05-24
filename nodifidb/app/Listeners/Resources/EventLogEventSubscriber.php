<?php

namespace App\Listeners;

use App\Events\EventLog\Created;

class EventLogEventSubscriber
{

    public function handleCreated($event)
    {
        $log = $event->log;



        $log->client()->save();
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(
            Created::class,
            self::class . '@handleCreated'
        );
    }
}
