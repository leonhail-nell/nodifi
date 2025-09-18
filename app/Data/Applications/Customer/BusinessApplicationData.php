<?php

declare(strict_types=1);

namespace App\Data\Applications\Customer;

use App\ApplicationForms\RoleTree\Data\Responses\RoleTreeData;
use App\BankStatements\Data\Responses\ClientExistingRequestRowData;
use App\Data\Data;
use App\Models\Application\Application;
use App\Models\Application\Person;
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
        public ?DateTimeImmutable $createdAt,
    ) {}

    public static function fromApplicationAndPerson(Application $application, Person $person): self
    {
        return new self(
            id: $application->id,
            guid: $application->guid,
            status: $application->status ?: ApplicationStatus::draft(),
            roleTree: RoleTreeData::fromApplication($application),
            bankStatementRequests: $person->bankStatementRequests
                ->reject(fn ($request) => $request->is_expired || $request->is_revoked)
                ->map(ClientExistingRequestRowData::fromBankStatementRequest(...))
                ->values()
                ->all(),
            factFindLocked: $application->fact_find_locked,
            createdAt: $application->created_at,
        );
    }
}
