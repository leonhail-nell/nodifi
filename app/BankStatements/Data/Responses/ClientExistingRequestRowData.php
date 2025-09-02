<?php

declare(strict_types=1);

namespace App\BankStatements\Data\Responses;

use App\BankStatements\Enums\RequestType;
use App\Data\Data;
use App\Models\Application\BankStatementRequest;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Vinkla\Hashids\Facades\Hashids;

#[TypeScript]
class ClientExistingRequestRowData extends Data
{
    public function __construct(
        public string $id,
        public string $hash,
        public string $subjectNames,
        public bool $isCompleted,
    ) {}

    public static function fromBankStatementRequest(BankStatementRequest $request): self
    {
        return new self(
            id: $request->id,
            hash: Hashids::encode($request->id),
            subjectNames: self::mapSubjectsName($request),
            isCompleted: $request->isCompleted,
        );
    }

    private static function mapSubjectsName(BankStatementRequest $bankStatementRequest): string
    {
        return match ($bankStatementRequest->request_type) {
            RequestType::Individual => $bankStatementRequest->individuals->pluck('name')->join(', '),
            RequestType::BusinessEntity => $bankStatementRequest->business->name ?: '',
        };
    }
}
