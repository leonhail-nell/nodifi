<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use App\Events\FlowStatus\Submitted as FlowStatusSubmitted;
use Illuminate\Support\Facades\Log;

class SalesforceEventSubscriber implements ShouldQueue
{

    /**
     * Handle application submitted events.
     */
    public function sendApplicationToSalesforce($event)
    {
        $flowStatus = $event->flowStatus;
        $flow = $flowStatus->flow;
        $application = $flowStatus->application;

        //call JB process TEMPORARY: logging the application and flow
        Log::info('LISTEN sendApplicationToSalesforce ', 
        ['application : ' . $application->id, 
        'flow : ' . $flow->slug]);
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {

        $events->listen(
            FlowStatusSubmitted::class,
            'App\Listeners\SalesforceEventSubscriber@sendApplicationToSalesforce'
        );

    }
}
