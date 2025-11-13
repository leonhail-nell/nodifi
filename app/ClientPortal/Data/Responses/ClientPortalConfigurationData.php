<?php

declare(strict_types=1);

namespace App\ClientPortal\Data\Responses;

use App\BankStatements\Data\SubjectData;
use App\Data\Data;
use App\DocumentCollection\Data\Responses\ExistingRequestData;
use App\Models\Application\Person;
use App\Models\Application\Reference;
use App\Nodifi\Support\PartTree\PartTree;
use RuntimeException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ClientPortalConfigurationData extends Data
{
    public function __construct(
        public bool $factFindEnabled,
        public bool $documentCollectionEnabled,
        public ?ExistingRequestData $existingDocumentCollectionRequest,
        /** @var \App\ClientPortal\Data\Responses\BankStatementRequestData[] $existingRequests */
        public array $existingRequests,
        /** @var \App\BankStatements\Data\SubjectData[] $entities */
        public array $entities,
    ) {}

    public static function fromPerson(Person $person): self
    {
        $activeDocumentCollectionRequest = $person->active_document_collection_request;

        return new self(
            factFindEnabled: $person->fact_find_enabled,
            documentCollectionEnabled: $activeDocumentCollectionRequest?->is_enabled_in_client_portal ?: false,
            existingDocumentCollectionRequest: filled($activeDocumentCollectionRequest)
                ? ExistingRequestData::fromDocumentCollectionRequest($activeDocumentCollectionRequest)
                : null,
            existingRequests: $person->bankStatementRequests
                ->reject(fn ($request) => $request->is_expired || $request->is_revoked)
                ->map(BankStatementRequestData::fromBankStatementRequest(...))
                ->values()
                ->all(),
            entities: PartTree::make($person->application ?? throw new RuntimeException('Person has no application'))
                ->entities()
                ->reject(fn ($entity) => $entity instanceof Reference)
                ->map(SubjectData::fromPartTreeEntity(...))
                ->all(),
        );
    }
}
