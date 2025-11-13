<?php

declare(strict_types=1);

namespace App\ClientPortal\Actions;

use App\DocumentCollection\Actions\CreateDocumentCollectionRequest;
use App\DocumentCollection\Actions\SyncDocumentCollectionRequest;
use App\DocumentCollection\Data\Requests\RecipientType;
use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\Person;
use Illuminate\Support\Collection;

final readonly class CreateOrSyncDocumentCollectionRequest
{
    public function __construct(
        private CreateDocumentCollectionRequest $createDocumentCollectionRequest,
        private SyncDocumentCollectionRequest $syncDocumentCollectionRequest,
    ) {}

    /**
     * @param  \Illuminate\Support\Collection<\App\DocumentCollection\Data\Requests\SubjectData>  $individuals
     * @param  \Illuminate\Support\Collection<\App\DocumentCollection\Data\Requests\SubjectData>  $entities
     */
    public function __invoke(
        Application $application,
        Person $recipient,
        bool $clientPortalAccessible,
        Collection $individuals,
        Collection $entities,
    ): ?DocumentCollectionRequest {
        $existingRequest = $recipient->active_document_collection_request;

        return match (true) {
            $clientPortalAccessible && filled($existingRequest) => tap($existingRequest, fn ($request) => $this->syncDocumentCollectionRequest->__invoke(
                documentCollectionRequest: $request,
                individuals: $individuals,
                entities: $entities,
                notifyRecipient: false,
                sentToPhone: false,
            )->update(['is_enabled_in_client_portal' => true])),
            ! $clientPortalAccessible && filled($existingRequest) => tap($existingRequest, fn ($request) => $request->update(['is_enabled_in_client_portal' => false])),
            $clientPortalAccessible && is_null($existingRequest) => tap($this->createDocumentCollectionRequest->__invoke(
                application: $application,
                recipient: $recipient->id,
                recipientType: RecipientType::Person,
                viaPhone: false,
                individuals: $individuals,
                entities: $entities,
                notifyRecipient: false,
            ), fn ($request) => $request->update(['is_enabled_in_client_portal' => true])),
            default => null,
        };
    }
}
