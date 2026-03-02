<?php

declare(strict_types=1);

namespace App\Data\Applications\Customer;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\BankStatements\Data\Responses\ClientExistingRequestRowData;
use App\Data\Data;
use App\Models\Application\Application;
use App\Models\Application\ApplicationUser;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationStatus;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IndividualApplicationData extends Data
{
    public function __construct(
        public string $id,
        public string $guid,
        public ApplicationStatus $status,
        /** @var \App\ApplicationForms\RoleTree\Data\Responses\NodeData[] $nodeData */
        public array $applicants,
        /** @var \App\BankStatements\Data\Responses\ClientExistingRequestRowData[] $existingRequests */
        public array $bankStatementRequests,
        public bool $isSoleTrader,
        public bool $factFindLocked,
        public bool $showFactFind,
        public bool $showDocumentCollection,
        public ?DateTimeImmutable $createdAt,
    ) {}

    public static function fromApplicationAndUserPivot(Application $application, ApplicationUser $applicationUser): self
    {
        $applicants = $application->parts()->whereIn('kind_id', [
            Kinds\Part::applicant(),
            Kinds\Part::nonBorrowingSpouse(),
        ])->get();

        /** @var \App\Models\Application\Person|null $person */
        $person = $applicationUser->person;

        return new self(
            id: $application->id,
            guid: $application->guid,
            status: $application->status ?: ApplicationStatus::draft(),
            applicants: $applicants
                ->map(NodeData::fromPart(...))
                ->toArray(),
            bankStatementRequests: $person?->bankStatementRequests
                ->reject(fn ($request) => $request->is_expired || $request->is_revoked)
                ->map(ClientExistingRequestRowData::fromBankStatementRequest(...))
                ->values()
                ->toArray()
                ?: [],
            isSoleTrader: $application->isCommercial(),
            factFindLocked: $application->fact_find_locked,
            showFactFind: $applicationUser->fact_find_enabled ?: false,
            showDocumentCollection: $person?->active_document_collection_request?->is_enabled_in_client_portal ?: false,
            createdAt: $application->created_at,
        );
    }
}
