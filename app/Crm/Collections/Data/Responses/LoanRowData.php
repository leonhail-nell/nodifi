<?php

declare(strict_types=1);

namespace App\Crm\Collections\Data\Responses;

use App\Data\Data;
use App\Enablement\Support\LoanDetails;
use App\Enums\Applications\ProductType;
use App\Models\Application\Loan;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class LoanRowData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly ?string $description,
        public readonly ?string $assignedTo,
        public readonly ?ProductType $productType,
        public readonly ?string $lender,
        public readonly ?CarbonInterface $startDate,
        public readonly ?CarbonInterface $maturityDate,
    ) {}

    public static function fromLoan(Loan $loan): self
    {
        return new self(
            id: $loan->applicationOrFail()->guid,
            description: vsprintf('%s %s', [
                LoanDetails::fromLoan($loan)->amountRequired()->toDollars(allowWholeNumber: true),
                $loan->description,
            ]),
            assignedTo: $loan->applicationOrFail()->owner?->name,
            productType: ProductType::tryFromLoanOrDefault($loan),
            lender: $loan->lender_name,
            startDate: $loan->applicationOrFail()->settlement_date,
            maturityDate: $loan->maturity_date,
        );
    }
}
