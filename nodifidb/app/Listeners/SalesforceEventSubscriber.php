<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use App\Events\Application\Submitted as ApplicationSubmitted;
use App\Events\Application\Created as ApplicationCreated;
use Illuminate\Support\Facades\Log;

class SalesforceEventSubscriber implements ShouldQueue
{

    /**
     * Handle application submitted events.
     */
    public function sendApplicationToSalesforce($event)
    {
        Log::info('LISTEN applicationSubmitted ', ['application: ' . $event->application->guid, 'email: ' . $event->user->email]);
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {

        //ApplicationCreated EVENT IS TEMPORARY - FOR TESTING PURPOSES, WE WILL MOVE THIS EVENT TO ApplicationSubmitted EVENT UNTIL WE DECIDE WHERE TO PUT THIS

/*
        $events->listen(
            ApplicationCreated::class,
            'App\Listeners\SalesforceEventSubscriber@sendApplicationToSalesforce'
        );
*/

    }
}
