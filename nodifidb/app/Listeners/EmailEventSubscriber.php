<?php

namespace App\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

use App\Events\Application\Created as ApplicationCreated;
use App\Events\Application\Submitted as ApplicationSubmitted;
use App\Events\User\Registered as UserRegistered;
use App\Events\User\Login as NewUserLoggedIn;
use Illuminate\Support\Facades\Log;

class EmailEventSubscriber implements ShouldQueue
{

    /**
     * Handle application submitted events.
     */
    public function sendCreatedAppEmail($event)
    {
        Log::info('LISTEN sendCreatedAppEmail', ['application: ' . $event->application->guid, 'email: ' . $event->user->email]);
    }

    /**
     * Handle application submitted events.
     */
    public function sendSubmittedAppEmail($event)
    {
        //WE'LL DISCUSS WITH DAVE WHEN THIS BEING CALLED
        Log::info('LISTEN sendSubmittedAppEmail', ['application: ' . $event->application->guid, 'email: ' . $event->user->email]);

    }

    /**
     * Handle application submitted events.
     */
    public function sendUserWelcomeEmail($event)
    {
        Log::info('LISTEN sendUserWelcomeEmail' , ['user: '. $event->user->username, 'email: '. $event->user->email]);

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
            'App\Listeners\EmailEventSubscriber@sendCreatedAppEmail'
        );

        $events->listen(
            ApplicationSubmitted::class,
            'App\Listeners\EmailEventSubscriber@sendSubmittedAppEmail'
        );

        $events->listen(
            UserRegistered::class,
            'App\Listeners\EmailEventSubscriber@sendUserWelcomeEmail'
        );
    }
}

?>