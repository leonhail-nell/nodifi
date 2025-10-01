<?php

declare(strict_types=1);

namespace App\ClientPortal\Data\Responses;

use App\BankStatements\Data\SubjectData;
use App\BankStatements\Enums\RequestType;
use App\BankStatements\Enums\StatementPeriod;
use App\Data\Data;
use App\Models\Application\BankStatementRequest;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class BankStatementRequestData extends Data
{
    public function __construct(
        public string $id,
        public StatementPeriod $statementPeriod,
        public bool $isCompleted,
        /** @var \App\BankStatements\Data\SubjectData[] $subjects */
        public array $subjects,
        public bool $updateRevokeStatus = false,
    ) {}

    public static function fromBankStatementRequest(BankStatementRequest $bankStatementRequest): self
    {
        return new self(
            id: $bankStatementRequest->id,
            statementPeriod: $bankStatementRequest->statement_period,
            isCompleted: $bankStatementRequest->is_completed,
            subjects: self::mapSubjects($bankStatementRequest),
        );
    }

    /**
     * @return \App\BankStatements\Data\SubjectData[]
     */
    private static function mapSubjects(BankStatementRequest $bankStatementRequest): array
    {
        return match ($bankStatementRequest->request_type) {
            RequestType::Individual => $bankStatementRequest->individuals->map(SubjectData::fromPerson(...))->all(),
            RequestType::BusinessEntity => collect([SubjectData::fromBusiness($bankStatementRequest->business)])->all(),
        };
    }
}
