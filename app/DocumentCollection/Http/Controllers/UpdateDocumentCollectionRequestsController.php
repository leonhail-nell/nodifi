<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Controllers;

use App\DocumentCollection\Actions\SyncDocumentCollectionRequest;
use App\DocumentCollection\Data\Responses\ExistingRequestData;
use App\DocumentCollection\Http\Requests\UpdateDocumentCollectionRequestsRequest;
use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionRequest;

final readonly class UpdateDocumentCollectionRequestsController
{
    public function __invoke(
        Application $application,
        DocumentCollectionRequest $documentCollectionRequest,
        UpdateDocumentCollectionRequestsRequest $request,
        SyncDocumentCollectionRequest $syncDocumentCollectionRequest,
    ) {
        return ExistingRequestData::fromDocumentCollectionRequest($syncDocumentCollectionRequest(
            documentCollectionRequest: $documentCollectionRequest,
            individuals: $request->individuals(),
            entities: $request->entities(),
            notifyRecipient: $request->boolean('notifyRecipient'),
            sentToPhone: $request->boolean('sendToPhone'),
        ));
    }
}
