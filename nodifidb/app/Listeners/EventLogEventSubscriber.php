<?php

namespace App\Listeners;

use App\Events\Application\Created as ApplicationCreated;
use App\Events\Application\Updated as ApplicationUpdated;
use App\Events\Application\Submitted as ApplicationSubmitted;
use App\Events\User\Registered as UserRegistered;
use App\Events\User\ForgotPassword as UserForgotPassword;

use App\Traits\EventData;

class EventLogEventSubscriber
{

    public function log($event)
    {
        $eventData = EventData::getEventData($event);

        EventData::eventLog($eventData);
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
/*
        $events->listen(
            ApplicationCreated::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );

        $events->listen(
            ApplicationUpdated::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );

        $events->listen(
            UserRegistered::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
        
        $events->listen(
            UserForgotPassword::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );*/
    }
}
