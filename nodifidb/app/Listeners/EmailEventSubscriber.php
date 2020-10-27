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
    public function sendAppEmail($event)
    {
        // Log::info('LISTEN sendAppEmail' . ['id ' => $event->user->id, 'email' => $event->user->email]);
        Session::flash('flash-status', 'Success');
    }

    /**
     * Handle application submitted events.
     */
    public function applicationSubmitted($event)
    {
        //WE'LL DISCUSS WITH DAVE WHEN THIS BEING CALLED

    }

    /**
     * Handle application submitted events.
     */
    public function sendUserWelcomeEmail($event)
    {
        // Log::info('LISTEN sendUserWelcomeEmail'. ['user ' => $event->user->id, 'email' => $event->user->email]);
        Session::flash('flash-status', 'Success');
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
            'App\Listeners\EmailEventSubscriber@sendAppEmail'
        );

        $events->listen(
            ApplicationSubmitted::class,
            'App\Listeners\EmailEventSubscriber@applicationSubmitted'
        );

        $events->listen(
            UserRegistered::class,
            'App\Listeners\EmailEventSubscriber@sendUserWelcomeEmail'
        );
    }
}

?>