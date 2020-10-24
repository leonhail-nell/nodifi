<?php

namespace App\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class EmailEventSubscriber implements ShouldQueue
{
    /**
     * Handle application created events.
     */
    public function applicationCreated($event)
    {

        echo "email.application.created";
        echo "\n";
        // 'App\Listeners\Email\SendApplicationLinkEmail'

        // e.g. call controller function here: EmailController@SendApplicationLinkEmail
    }

    /**
     * Handle application updated events.
     */
    public function applicationUpdated($event)
    {

        // ... no action needed for emails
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
    public function scenarioSubmitted($event)
    {

        // 'App\Listeners\Email\SendScenarioReceivedEmail',

        // e.g. call controller function here: EmailController@sendScenarioReceivedEmail

    }

    /**
     * Handle application submitted events.
     */
    public function userRegistered($event)
    {

        // 'App\Listeners\Email\SendScenarioReceivedEmail',

        // e.g. call controller function here: EmailController@sendRegistrationEmail

    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(
            'email.application.created',
            'App\Listeners\EmailEventSubscriber@applicationCreated'
        );

        $events->listen(
            'email.application.updated',
            'App\Listeners\EmailEventSubscriber@applicationUpdated'
        );

        $events->listen(
            'email.application.submitted',
            'App\Listeners\EmailEventSubscriber@applicationSubmitted'
        );

        $events->listen(
            'email.scenario.submitted',
            'App\Listeners\EmailEventSubscriber@scenarioSubmitted'
        );

        $events->listen(
            'email.user.registered',
            'App\Listeners\EmailEventSubscriber@userRegistered'
        );

        // ... etc
    }
}

?>