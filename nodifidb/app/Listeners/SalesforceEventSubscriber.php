<?php

namespace App\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class SalesforceEventSubscriber implements ShouldQueue
{
    /**
     * Handle application created events.
     */
    public function applicationCreated($event) //$event is the id you pass from the controller
    {
        echo "salesforce.application.created"; echo "\n";
        // dd($event, "other event");
        // ... no Salesforce action required here
    }

    /**
     * Handle application updated events.
     */
    public function applicationUpdated($event)
    {
        // 'App\Listeners\Salesforce\SendFetchRequestForApplication',

        // e.g. call controller function here: SalesforceController@SendFetchRequestForApplication
    }

    /**
     * Handle application submitted events.
     */
    public function applicationSubmitted($event)
    {

        // 'App\Listeners\Salesforce\SendFetchRequestForApplication',

        // e.g. call controller function here: SalesforceController@SendFetchRequestForApplication
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(
            'salesforce.application.created',
            'App\Listeners\SalesforceEventSubscriber@applicationCreated');

        $events->listen(
            'salesforce.application.updated',
            'App\Listeners\SalesforceEventSubscriber@applicationUpdated'
        );

        $events->listen(
            'salesforce.application.submitted',
            'App\Listeners\SalesforceEventSubscriber@applicationSubmitted'
        );

    }
}
