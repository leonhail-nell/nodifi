<?php

namespace App\Listeners;

use App\Events\Application\Cloned as ApplicationCloned;
use App\Events\Application\Created as ApplicationCreated;
use App\Events\Application\Invited as ApplicationInvitation;
use App\Events\Application\Submitted as ApplicationSubmitted;
use App\Events\Application\Template as ApplicationTemplate;
use App\Events\Application\Converted as ApplicationConvert;
use App\Events\Bid\GeneratedPdf as BidGeneratedPdf;
use App\Events\Calculation\Calculate as ApplicationCalculated;
use App\Events\FlowStatus\Created as FlowStatusCreated;
use App\Events\FlowStatus\Completed as FlowStatusCompleted;
use App\Events\Lead\Created as LeadCreated;
use App\Events\Lead\Expand as LeadExpanded;
use App\Events\Services\TriggeredService as TriggeredService;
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
        $events->listen(
            FlowStatusCreated::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
        $events->listen(
            FlowStatusCompleted::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
        $events->listen(
            LeadCreated::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
        $events->listen(
            ApplicationCreated::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
        $events->listen(
            BidGeneratedPdf::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
        $events->listen(
            ApplicationInvitation::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
        $events->listen(
            ApplicationCloned::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
        $events->listen(
            ApplicationSubmitted::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
        $events->listen(
            ApplicationTemplate::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
        $events->listen(
            ApplicationConvert::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
        $events->listen(
            LeadExpanded::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
        $events->listen(
            ApplicationCalculated::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
        $events->listen(
            TriggeredService::class,
            'App\Listeners\EventLogEventSubscriber@log'
        );
    }
}
