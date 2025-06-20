<?php

declare(strict_types=1);

namespace App\BankStatements\Data;

use App\BankStatements\Enums\RequestType;
use App\BankStatements\Enums\StatementPeriod;
use App\Data\Data;
use App\Models\Application\BankStatementRequest;
use DateTimeImmutable;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ExistingRequestData extends Data
{
    public function __construct(
        public string $id,
        public string $link,
        public bool $sentViaSms,
        public StatementPeriod $statementPeriod,
        public RequestType $requestType,
        public bool $isRevoked,
        public bool $isExpired,
        public bool $isCompleted,
        /** @var \Illuminate\Support\Collection<array-key, \App\BankStatements\Data\SubjectData> $subjects */
        public Collection $subjects,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public ?DateTimeImmutable $createdAt,
    ) {}

    public static function fromBankStatementRequest(BankStatementRequest $bankStatementRequest): self
    {
        return new self(
            id: $bankStatementRequest->id,
            link: $bankStatementRequest->link,
            sentViaSms: $bankStatementRequest->via_sms,
            statementPeriod: $bankStatementRequest->statement_period,
            requestType: $bankStatementRequest->request_type,
            createdAt: $bankStatementRequest->created_at,
            isRevoked: $bankStatementRequest->is_revoked,
            isExpired: $bankStatementRequest->is_expired,
            isCompleted: $bankStatementRequest->is_completed,
            subjects: self::mapSubjects($bankStatementRequest),
        );
    }

    /**
     * @return \Illuminate\Support\Collection<int, SubjectData>
     */
    private static function mapSubjects(BankStatementRequest $bankStatementRequest): Collection
    {
        return match ($bankStatementRequest->request_type) {
            RequestType::Individual => $bankStatementRequest->individuals->map(SubjectData::fromPerson(...)),
            RequestType::BusinessEntity => collect([SubjectData::fromBusiness($bankStatementRequest->business)]),
        };
    }
}
