<?php

namespace App\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

use App\Events\Application\Created as ApplicationCreated;
use App\Events\Application\Submitted as ApplicationSubmitted;
use App\Events\User\Registered as UserRegistered;
use App\Events\User\Login as NewUserLoggedIn;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class EmailEventSubscriber implements ShouldQueue
{
    /**
     * Handle application created events.
     */
    public function applicationCreated($event)
    {
        Log::info('LISTEN ' . $event->event_name, ['data' => [$event->user->id, $event->application]]);
        Session::flash('flash-status', 'Success');
    }

    /**
     * Handle application submitted events.
     */
    public function applicationSubmitted($event)
    {
        // 'App\Listeners\Email\SendScenarioReceivedEmail',

        // e.g. call controller function here: EmailController@SendApplicationReceivedEmail

    }

    /**
     * Handle application submitted events.
     */
    public function userRegistered($event)
    {

    }

    /**
     * Handle application submitted events.
     */
    public function userLogin($event)
    {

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
            'App\Listeners\EmailEventSubscriber@applicationCreated'
        );

        $events->listen(
            ApplicationSubmitted::class,
            'App\Listeners\EmailEventSubscriber@applicationSubmitted'
        );

        $events->listen(
            UserRegistered::class,
            'App\Listeners\EmailEventSubscriber@userRegistered'
        );

        $events->listen(
            NewUserLoggedIn::class,
            'App\Listeners\EmailEventSubscriber@userRegistered'
        );
    }
}

?>