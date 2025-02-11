<?php

namespace App\Listeners;

use App\Events\Bid\GeneratedPdf;
use App\Jobs\ApplicationBidToGoogleSheet;
use App\Models\Application\Application;

class BidSubscriber
{
    public function pushToGoogleSheet($event)
    {
        ApplicationBidToGoogleSheet::dispatch(
            Application::with([
                'bid.bidLenders',
                'eventLogs' => fn ($query) => $query->where('event_id', 6)->latest()->take(1),
            ])->firstWhere('guid', $event->application->guid),
            tenancy()->tenant->name,
        );
    }

    public function subscribe($events)
    {
        $events->listen(GeneratedPdf::class, [self::class, 'pushToGoogleSheet']);
    }
}
