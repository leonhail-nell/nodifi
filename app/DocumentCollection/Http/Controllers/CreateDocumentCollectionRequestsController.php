<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Controllers;

use App\DocumentCollection\Actions\CreateDocumentCollectionRequest;
use App\DocumentCollection\Data\Responses\ExistingRequestData;
use App\DocumentCollection\Http\Requests\CreateDocumentCollectionRequestsRequest;
use App\Models\Application\Application;

final readonly class CreateDocumentCollectionRequestsController
{
    public function __invoke(
        Application $application,
        CreateDocumentCollectionRequestsRequest $request,
        CreateDocumentCollectionRequest $createDocumentCollectionRequest,
    ) {
        return ExistingRequestData::fromDocumentCollectionRequest($createDocumentCollectionRequest(
            application: $application,
            recipient: $request->input('recipient'),
            recipientType: $request->recipientType(),
            viaPhone: $request->boolean('sendToPhone'),
            individuals: $request->individuals(),
            entities: $request->entities(),
        ));
    }
}
