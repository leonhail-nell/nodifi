<?php

namespace App\Listeners;


class EventLogEventSubscriber
{
    /**
     * Handle application updated events.
     */
    public function create($event)
    {
        $eventData = $event->data;
        $elc = new EventLogController();

        $eventLogData =    [
            'user_id'    => $eventData->user,
            'event'      => $eventData->id,
            'ip'         => $eventData->ip(),
            'url'        => $eventData->url()
        ];

        $elc->create($eventLogData);
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(
            'log.application.created',
            'App\Listeners\EventLogEventSubscriber@create'
        );

        $events->listen(
            'log.application.updated',
            'App\Listeners\EventLogEventSubscriber@create'
        );

        $events->listen(
            'log.application.submitted',
            'App\Listeners\EventLogEventSubscriber@create'
        );

        $events->listen(
            'log.scenario.submitted',
            'App\Listeners\EventLogEventSubscriber@create'
        );

        $events->listen(
            'log.user.registered',
            'App\Listeners\EventLogEventSubscriber@create'
        );

        $events->listen(
            'log.user.login',
            'App\Listeners\EventLogEventSubscriber@create'
        );

        $events->listen(
            'log.user.logout',
            'App\Listeners\EventLogEventSubscriber@create'
        );
    }
}
