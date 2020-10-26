<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use App\Events\Application\Submitted as ApplicationSubmitted;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class SalesforceEventSubscriber implements ShouldQueue
{

    /**
     * Handle application submitted events.
     */
    public function applicationSubmitted($event)
    {
        // 'App\Listeners\Salesforce\SendFetchRequestForApplication',
        // e.g. call controller function here: SalesforceController@SendFetchRequestForApplication
        Log::info('LISTEN ' . $event->event_name, ['data' => [$event->user->id, $event->application]]);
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
            ApplicationSubmitted::class,
            'App\Listeners\SalesforceEventSubscriber@applicationSubmitted'
        );

    }
}
