<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Models\Application\Loan;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class LoanDetailsData extends Data
{
    public function __construct(
        public string $id,
        public bool $isUnsecured,
        public LenderDetailsData $lenderDetailsData,
        public FundingInsuranceData $fundingInsuranceData,
        public ?FundingRequirementsData $fundingRequirementsData,
    ) {}

    public static function fromLoan(Loan $loan): self
    {
        return new self(
            id: $loan->id,
            isUnsecured: $isUnsecured = $loan->isUnsecured(),
            lenderDetailsData: LenderDetailsData::fromLoan($loan),
            fundingInsuranceData: FundingInsuranceData::fromLoan($loan),
            fundingRequirementsData: $isUnsecured
                ? null
                : FundingRequirementsData::fromLoan($loan),
        );
    }
}
