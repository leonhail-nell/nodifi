<?php

declare(strict_types=1);

namespace App\Data\Applications\Customer;

use App\ApplicationForms\RoleTree\Data\Responses\RoleTreeData;
use App\BankStatements\Data\Responses\ClientExistingRequestRowData;
use App\Data\Data;
use App\Models\Application\Application;
use App\Models\Application\ApplicationUser;
use App\Nodifi\Enum\Values\ApplicationStatus;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class BusinessApplicationData extends Data
{
    public function __construct(
        public string $id,
        public string $guid,
        public ApplicationStatus $status,
        public RoleTreeData $roleTree,
        /** @var \App\BankStatements\Data\Responses\ClientExistingRequestRowData[] $existingRequests */
        public array $bankStatementRequests,
        public bool $factFindLocked,
        public bool $showFactFind,
        public bool $showDocumentCollection,
        public ?DateTimeImmutable $createdAt,
    ) {}

    public static function fromApplicationAndUserPivot(Application $application, ApplicationUser $applicationUser): self
    {
        /** @var \App\Models\Application\Person|null $person */
        $person = $applicationUser->person;

        return new self(
            id: $application->id,
            guid: $application->guid,
            status: $application->status ?: ApplicationStatus::draft(),
            roleTree: RoleTreeData::fromApplication($application),
            bankStatementRequests: $person?->bankStatementRequests
                ->reject(fn ($request) => $request->is_expired || $request->is_revoked)
                ->map(ClientExistingRequestRowData::fromBankStatementRequest(...))
                ->values()
                ->all()
                ?: [],
            factFindLocked: $application->fact_find_locked,
            showFactFind: $applicationUser->fact_find_enabled ?: false,
            showDocumentCollection: $person?->active_document_collection_request?->is_enabled_in_client_portal ?: false,
            createdAt: $application->created_at,
        );
    }
}
