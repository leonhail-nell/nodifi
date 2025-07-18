<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Controllers;

use App\DocumentCollection\Actions\SyncDocumentCollectionRequest;
use App\DocumentCollection\Data\Responses\ExistingRequestData;
use App\DocumentCollection\Http\Requests\CreateDocumentCollectionRequestsRequest;
use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionRequest;
use Illuminate\Support\Facades\Date;
use RuntimeException;

final readonly class CreateDocumentCollectionRequestsController
{
    public function __invoke(
        Application $application,
        CreateDocumentCollectionRequestsRequest $request,
        SyncDocumentCollectionRequest $syncDocumentCollectionRequest,
    ) {
        $documentCollectionRequest = $application->documentCollectionRequests()->create([
            $this->withRecipientType($request) => $request->input('recipient'),
            'expires_at' => Date::now()->addDays(DocumentCollectionRequest::DEFAULT_EXPIRATION_DAYS),
        ]);

        return ExistingRequestData::fromDocumentCollectionRequest($syncDocumentCollectionRequest(
            documentCollectionRequest: $documentCollectionRequest,
            individuals: $request->individuals(),
            entities: $request->entities(),
        ));
    }

    private function withRecipientType(CreateDocumentCollectionRequestsRequest $request): string
    {
        return match (true) {
            $request->hasRecipientPerson() => 'recipient_id',
            $request->hasRecipientEmail() => 'recipient_email',
            $request->hasRecipientPhone() => 'recipient_phone',
            default => throw new RuntimeException('Invalid recipient type provided.'),
        };
    }
}
