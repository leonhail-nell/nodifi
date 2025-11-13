<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Controllers\CustomerPortal;

use App\DocumentCollection\Notifications\DocumentsReceived;
use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;

final readonly class FinishDocumentCollectionController
{
    public function __invoke(
        Request $request,
        Application $application,
        DocumentCollectionRequest $documentCollectionRequest,
    ) {
        throw_if(
            is_null($person = $application->findPersonByCustomerUser($request->authenticatedUser()))
            || $person->id !== $documentCollectionRequest->recipient_id
            || ! $documentCollectionRequest->is_enabled_in_client_portal,
            new AuthorizationException()
        );

        $application
            ->owner
            ?->notify(new DocumentsReceived($documentCollectionRequest));

        return response()->noContent();
    }
}
