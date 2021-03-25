<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use App\Events\FlowStatus\Completed as FlowStatusCompleted;
use Illuminate\Support\Facades\Log;
use App\Jobs\Jitterbit\JitterbitFlowCompleted;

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

        dispatch(new JitterbitFlowCompleted($application->id));
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {

        $events->listen(
            FlowStatusCompleted::class,
            'App\Listeners\SalesforceEventSubscriber@sendApplicationToSalesforce'
        );

    }
}
