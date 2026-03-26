<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Data\Responses;

use App\Data\Data;
use App\Data\LenderData;
use App\Enablement\Support\LoanDetails;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class PipelineExpandedDealData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly ?string $brokerId,
        public readonly ?string $brokerName,
        public readonly string $enquiryNumber,
        public readonly ?string $applicantName,
        public readonly ?CarbonInterface $settlementDate,
        public readonly string $dealName,
        public readonly ?LenderData $lender,
        public readonly ?string $lenderReference,
        public readonly Money $originationFee,
        public readonly Money $lenderRebate,
        public readonly Money $brokerage,
        public readonly Money $totalCommission,
        public readonly Money $naf,
        public readonly ?string $introducer,
        public readonly ?string $introducerContact,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $loan = $application->loanOrFail();
        $loanDetails = LoanDetails::fromLoan($loan);

        return new self(
            id: $application->id,
            brokerId: $application->owner?->id,
            brokerName: $application->owner?->name,
            enquiryNumber: $application->enquiry_reference ?: '',
            applicantName: $application->primaryApplicant()?->name,
            settlementDate: $application->status?->isClosedWon()
                ? $application->settlement_date
                : $loan->estimated_settlement,
            dealName: $application->display_name,
            lender: $loan->actualLender ? LenderData::fromLender($loan->actualLender) : null,
            lenderReference: $loan->actual_lender_reference,
            originationFee: $loanDetails->originationFee->removeGst(),
            lenderRebate: $loanDetails->lenderRebate()->removeGst(),
            brokerage: $loanDetails->brokerageExGst()->amount->removeGst(),
            totalCommission: $loan->total_commissions->removeGst(),
            naf: $loanDetails->amountFinanced(),
            introducer: $application->referredBy?->defaultGroup?->name,
            introducerContact: $application->referredBy?->name,
        );
    }
}
