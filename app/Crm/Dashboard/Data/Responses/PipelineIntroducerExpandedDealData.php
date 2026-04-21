<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Data\Responses;

use App\Data\Data;
use App\Data\LenderData;
use App\Enablement\Support\LoanDetails;
use App\Models\Application\Application;
use App\Models\Application\ReferralHubAgreement;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\SplitCalculator;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class PipelineIntroducerExpandedDealData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly ?string $introducerId,
        public readonly ?string $introducerName,
        public readonly ?string $introducerContact,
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
        public readonly ?Money $partnerSplit,
        public readonly ?Money $netCommission,
    ) {}

    public static function fromApplication(Application $application, bool $isAfx, ?ReferralHubAgreement $agreement = null): self
    {
        $loan = $application->loanOrFail();
        $loanDetails = LoanDetails::fromLoan($loan);

        $totalCommission = $loan->total_commissions->removeGst();

        $partnerSplit = $isAfx
            ? SplitCalculator::fromLoanAndAgreement($loan, $agreement)->toMoney()->removeGst()
            : null;

        return new self(
            id: $application->id,
            introducerId: $application->referredBy?->defaultGroupOrFail()->id,
            introducerName: $application->referredBy?->defaultGroupOrFail()->name,
            introducerContact: $application->referredBy?->name,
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
            brokerage: $loanDetails->brokerageExGst()->amount,
            totalCommission: $totalCommission,
            naf: $loanDetails->amountFinanced(),
            partnerSplit: $partnerSplit,
            netCommission: filled($partnerSplit)
                ? $totalCommission->minus($partnerSplit)
                : null,
        );
    }
}
