<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Controllers;

use App\DocumentCollection\Notifications\DocumentsReceived;
use App\Models\Application\DocumentCollectionRequest;

class FinishDocumentCollectionController
{
    public function __invoke(string $hashId)
    {
        /** @var \App\Models\Application\DocumentCollectionRequest $documentCollectionRequest */
        $documentCollectionRequest = DocumentCollectionRequest::query()
            ->whereHashedId($hashId)
            ->firstOrFail();

        $documentCollectionRequest
            ->application
            ->owner
            ?->notify(new DocumentsReceived($documentCollectionRequest));

        return response()->noContent();
    }
}
