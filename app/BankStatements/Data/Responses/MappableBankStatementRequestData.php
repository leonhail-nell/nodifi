<?php

declare(strict_types=1);

namespace App\BankStatements\Data\Responses;

use App\Data\Data;
use App\Models\Application\BankStatementRequest;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class MappableBankStatementRequestData extends Data
{
    public function __construct(
        public string $id,
        public string $title,
    ) {}

    public static function fromBankStatement(BankStatementRequest $bankStatementRequest): self
    {
        return new self(
            id: $bankStatementRequest->id,
            title: $bankStatementRequest->title,
        );
    }
}
