<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Controllers\CustomerPortal;

use App\DocumentCollection\Data\Responses\ExistingRequestData;
use App\Models\Application\Application;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;

final readonly class GetDocumentCollectionRequestController
{
    public function __invoke(
        Request $request,
        Application $application,
    ) {
        $person = $application->findPersonByCustomerUser($request->authenticatedUser());

        throw_unless(
            $person?->active_document_collection_request?->is_enabled_in_client_portal ?: false,
            new AuthorizationException()
        );

        return ExistingRequestData::fromDocumentCollectionRequest(
            $person->active_document_collection_request,
        );
    }
}
