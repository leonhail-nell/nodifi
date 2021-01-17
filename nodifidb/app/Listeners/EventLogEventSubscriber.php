<?php

namespace App\Listeners;

use App\Events\FlowStatus\Created as FlowStatusCreated;
use App\Events\FlowStatus\Updated as FlowStatusUpdated;
use App\Events\User\Registered as UserRegistered;

use App\Http\Helpers\EventHelpers;
use App\Http\Controllers\EventLogController;

class EventLogEventSubscriber
{

    public function log($event)
    {
        $eventlog = new EventLogController();
        $eventlog->create($event->flowStatus);
       
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        // $events->listen(
        //     FlowStatusCreated::class,
        //     'App\Listeners\EventLogEventSubscriber@log'
        // );
        $events->listen(
            FlowStatusUpdated::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
    }
}
