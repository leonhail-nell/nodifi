<?php

namespace App\Listeners;

use App\Events\Application\Cloned as ApplicationCloned;
use App\Events\Application\Created as ApplicationCreated;
use App\Events\Application\Invited as ApplicationInvitation;
use App\Events\Application\Submitted as ApplicationSubmitted;
use App\Events\Bid\GeneratedPdf as BidGeneratedPdf;
use App\Events\FlowStatus\Created as FlowStatusCreated;
use App\Events\FlowStatus\Completed as FlowStatusCompleted;
use App\Events\Lead\Created as LeadCreated;
use App\Http\Controllers\EventLogController;

class EventLogEventSubscriber
{

    public function log($event)
    {
        $eventLog = new EventLogController();
        $eventLog->create($event, $event->eventName);
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $logFunction = 'App\Listeners\EventLogEventSubscriber@log';

        $events->listen( LeadCreated::class          , $logFunction );
        $events->listen( BidGeneratedPdf::class      , $logFunction );

        // FlowStatus
        $events->listen( FlowStatusCreated::class    , $logFunction );
        $events->listen( FlowStatusCompleted::class  , $logFunction );

        // Application
        $events->listen( ApplicationCreated::class   , $logFunction );
        $events->listen( ApplicationInvitation::class, $logFunction );
        $events->listen( ApplicationCloned::class    , $logFunction );
        $events->listen( ApplicationSubmitted::class , $logFunction );

        // Groups
        $events->listen( \App\Events\Group\Created::class, $logFunction );
        $events->listen( \App\Events\Group\Updated::class, $logFunction );
        $events->listen( \App\Events\Group\Deleted::class, $logFunction );
    }
}
