<?php

namespace App\Listeners;

use App\Events\Application\Created as ApplicationCreated;
use App\Events\Application\Submitted as ApplicationSubmitted;
use App\Events\User\Registered as UserRegistered;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\EventLogController;
use App\Http\Helpers\DataHelpers;

class EventLogEventSubscriber
{
    const APPLICATION_CREATED = 'applications.created';
    const APPLICATION_UPDATED = 'applications.updated';
    const USER_REGISTERED = 'users.registered';
    /**
     * Handle application updated events.
     */
    public function logCreatedApp($event)
    {
        $eventLogData =    [
            'event'      => self::APPLICATION_CREATED
        ];
        $saved = DataHelpers::eventLog($eventLogData);

        if($saved) {
            Session::flash('flash-status', 'Success');
        }

        Log::info('LISTEN applicationCreated ' . $event->application->id);
    }

    public function logUpdatedApp($event)
    {
        $eventLogData =    [
            'event'      => self::APPLICATION_UPDATED
        ];
        $saved = DataHelpers::eventLog($eventLogData);

        if ($saved) {
            Session::flash('flash-status', 'Success');
        }

        Log::info('LISTEN applicationUpdated ' . $event->application->id);
    }

    public function logNewUser($event)
    {
        $eventLogData =    [
            'event'      => self::USER_REGISTERED,
            'user_id'    => $event->user->id
        ];
        $saved = DataHelpers::eventLog($eventLogData);

        if ($saved) {
            Session::flash('flash-status', 'Success');
        }

        Log::info('LISTEN applicationUpdated ' . $event->user->id);
    }


    // public function addUserLog($event)
    // {
    //     $eventLogData =    [
    //         'user_id'    => \Auth::User()->id,
    //         'event'      => 'application.created',
    //         'ip'         => \Request::ip()
    //     ];
    //     $elc = new EventLogController();
    //     $isSave = $elc->create($eventLogData);

    //     if ($isSave) {
    //         Session::flash('flash-status', 'Success');
    //         Log::info('LISTEN ' . $event->event_name, ['data' => $eventLogData]);
    //     }

    //     Log::info('LISTEN ' . $event->application->id);
    // }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(
            ApplicationCreated::class,
            'App\Listeners\EventLogEventSubscriber@logCreatedApp'
        );

        $events->listen(
            ApplicationUpdated::class,
            'App\Listeners\EventLogEventSubscriber@logUpdatedApp'
        );

        // $events->listen(
        //     ApplicationSubmitted::class,
        //     'App\Listeners\EventLogEventSubscriber@create'
        // );

        $events->listen(
            UserRegistered::class,
            'App\Listeners\EventLogEventSubscriber@logNewUser'
        );
    }
}
