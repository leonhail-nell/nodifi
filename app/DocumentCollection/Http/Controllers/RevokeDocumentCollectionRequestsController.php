<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Controllers;

use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionRequest;

final readonly class RevokeDocumentCollectionRequestsController
{
    public function __invoke(
        Application $application,
        DocumentCollectionRequest $documentCollectionRequest,
    ) {
        $documentCollectionRequest->revoke();

        return response()->noContent();
    }
}
