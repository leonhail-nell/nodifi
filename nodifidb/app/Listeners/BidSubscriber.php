<?php

namespace App\Listeners;

use App\Events\Bid\GeneratedPdf;
use App\Http\Helpers\JsonApi\Resources;
use App\Jobs\ApplicationBidToGoogleSheet;

class BidSubscriber
{
    public function pushToGoogleSheet($event)
    {
        ApplicationBidToGoogleSheet::dispatch(
            Resources::getModel('applications')->with([
                'bid.bidLenders',
                'eventLogs' => fn ($query) => $query->where('event_id', 6)->latest()->take(1),
            ])->firstWhere('guid', $event->application->guid),
            /** @psalm-suppress NoInterfaceProperties */
            tenancy()->tenant->name,
        );
    }

    public function subscribe($events)
    {
        $events->listen(GeneratedPdf::class, self::class.'@pushToGoogleSheet');
    }
}
