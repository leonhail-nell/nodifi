<?php

declare(strict_types=1);

namespace App\BankStatements\Data\Responses;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class MappedLivingExpensesData extends Data
{
    public function __construct(
        /** @var \App\BankStatements\Data\Responses\MappableBankStatementRequestData[] */
        public array $mappableRequests,
        public MappedLivingExpenseData $mappedLivingExpenses,
    ) {}
}
