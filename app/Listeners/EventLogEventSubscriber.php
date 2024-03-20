<?php

namespace App\Listeners;

use App\Events\Application\Adopted as ApplicationAdopted;
use App\Events\Application\Cloned as ApplicationCloned;
use App\Events\Application\Converted as ApplicationConvert;
use App\Events\Application\Created as ApplicationCreated;
use App\Events\Application\Invited as ApplicationInvitation;
use App\Events\Application\Submitted as ApplicationSubmitted;
use App\Events\Application\Template as ApplicationTemplate;
use App\Events\Bid\GeneratedPdf as BidGeneratedPdf;
use App\Events\Calculation\Calculate as ApplicationCalculated;
use App\Events\EquifaxEnabled;
use App\Events\FlowStatus\Completed as FlowStatusCompleted;
use App\Events\FlowStatus\Created as FlowStatusCreated;
use App\Events\Lead\Created as LeadCreated;
use App\Events\Lead\Expand as LeadExpanded;
use App\Events\Services\TriggeredService as TriggeredService;
use App\Events\SimpleKycRequestSent;
use App\Events\User\Registered;
use App\Http\Controllers\EventLogController;
use Illuminate\Events\Dispatcher;

class EventLogEventSubscriber
{
    public function log($event)
    {
        $eventLog = new EventLogController();
        $eventLog->create($event, $event->eventName);
    }

    /**
     * Register the listeners for the subscriber.
     */
    public function subscribe(Dispatcher $events)
    {
        $logFunction = 'App\Listeners\EventLogEventSubscriber@log';

        $events->listen(LeadCreated::class, $logFunction);
        $events->listen(BidGeneratedPdf::class, $logFunction);
        $events->listen(LeadExpanded::class, $logFunction);
        $events->listen(TriggeredService::class, $logFunction);
        $events->listen(SimpleKycRequestSent::class, $logFunction);
        $events->listen(EquifaxEnabled::class, $logFunction);

        // FlowStatus
        $events->listen(FlowStatusCreated::class, $logFunction);
        $events->listen(FlowStatusCompleted::class, $logFunction);

        // Application
        $events->listen(ApplicationAdopted::class, $logFunction);
        $events->listen(ApplicationCreated::class, $logFunction);
        $events->listen(ApplicationInvitation::class, $logFunction);
        $events->listen(ApplicationCloned::class, $logFunction);
        $events->listen(ApplicationSubmitted::class, $logFunction);
        $events->listen(ApplicationTemplate::class, $logFunction);
        $events->listen(ApplicationConvert::class, $logFunction);
        $events->listen(ApplicationCalculated::class, $logFunction);

        // User
        $events->listen(Registered::class, $logFunction);

        // Groups
        // temporarilly disabled. We need to fix the foreign key / COD so groups can be deleted
        $events->listen(\App\Events\Group\Created::class, $logFunction);
        $events->listen(\App\Events\Group\Updated::class, $logFunction);
        $events->listen(\App\Events\Group\Deleted::class, $logFunction);
    }
}
