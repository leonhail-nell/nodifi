<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Enums\Applications\ProductType;
use App\Models\Application\Loan;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class LoanDetailsData extends Data
{
    public function __construct(
        public string $id,
        public bool $isApplicationClosed,
        public bool $isUnsecured,
        public ?ProductType $productType,
        public ?CarbonInterface $settlementDate,
        public LenderDetailsData $lenderDetailsData,
        public FundingInsuranceData $fundingInsuranceData,
        public ?FundingRequirementsData $fundingRequirementsData,
    ) {}

    public static function fromLoan(Loan $loan): self
    {
        $application = $loan->application()->firstOrFail();
        $isUnsecured = $loan->isUnsecured();

        return new self(
            id: $loan->id,
            isApplicationClosed: $loan->application?->isClosed() ?: false,
            isUnsecured: $isUnsecured,
            productType: $loan->product_type ?: ProductType::defaultForApplication($application),
            settlementDate: $application->settlement_date,
            lenderDetailsData: LenderDetailsData::fromLoan($loan),
            fundingInsuranceData: FundingInsuranceData::fromLoan($loan),
            fundingRequirementsData: $isUnsecured
                ? null
                : FundingRequirementsData::fromLoan($loan),
        );
    }
}
