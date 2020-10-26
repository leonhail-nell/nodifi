<?php

namespace App\Listeners;

use App\Events\Application\Created as ApplicationCreated;
use App\Events\Application\Submitted as ApplicationSubmitted;
use App\Events\User\Login as UserLoggedIn;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\EventLogController;

class EventLogEventSubscriber
{
    /**
     * Handle application updated events.
     */
    public function create($event)
    {
       $eventLogData =    [
            'user_id'    => $event->user->id,
            'event'      => $event->event_name,
            'ip'         => \Request::ip()
        ];
        $elc = new EventLogController();
        $isSave = $elc->create($eventLogData);

        if ($isSave) {
            Session::flash('flash-status', 'Success');
            Log::info('LISTEN '.$event->event_name, ['data' => $eventLogData]);
        }
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(
            ApplicationCreated::class,
            'App\Listeners\EventLogEventSubscriber@create'
        );

        $events->listen(
            ApplicationSubmitted::class,
            'App\Listeners\EventLogEventSubscriber@create'
        );

        $events->listen(
            UserLoggedIn::class,
            'App\Listeners\EventLogEventSubscriber@create'
        );
    }
}
