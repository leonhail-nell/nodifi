<?php

namespace App\Listeners;

use App\Events\FlowStatus\Created as FlowStatusCreated;
use App\Events\FlowStatus\Completed as FlowStatusCompleted;
use App\Events\Lead\Created as LeadCreated;
use App\Events\User\Registered as UserRegistered;
use App\Events\User\ForgotPassword as UserForgotPassword;

use App\Http\Helpers\EventHelpers;
use App\Http\Controllers\EventLogController;

class EventLogEventSubscriber
{

    public function log($event)
    {
        $eventLog = new EventLogController();
        $eventLog->create($event, $event->eventName);
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(
            FlowStatusCreated::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
        $events->listen(
            FlowStatusCompleted::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
        $events->listen(
            LeadCreated::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
    }
}
