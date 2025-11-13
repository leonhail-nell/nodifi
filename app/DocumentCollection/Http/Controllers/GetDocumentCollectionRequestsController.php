<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Controllers;

use App\DocumentCollection\Data\Responses\RecipientData;
use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionRequest;

class GetDocumentCollectionRequestsController
{
    public function __invoke(
        Application $application,
    ) {
        $others = $application
            ->documentCollectionRequests
            ->filter->is_for_custom_recipient
            ->values()
            ->groupBy(fn (DocumentCollectionRequest $request) => $request->recipient_phone_or_email)
            ->map(fn ($requests, $key) => RecipientData::fromNameAndRequest($key, $requests->filter->is_active->first()));

        return $application
            ->peopleOnPartTree()
            ->map(RecipientData::fromPerson(...))
            ->merge($others)
            ->values();
    }
}
