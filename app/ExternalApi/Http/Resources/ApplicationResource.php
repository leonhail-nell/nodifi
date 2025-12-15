<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Resources;

use App\Enablement\Support\LoanDetails;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Support\SplitCalculator;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Application\Application
 */
class ApplicationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $details = LoanDetails::fromApplication($this->resource);

        return [
            'id' => $this->id,
            'guid' => $this->guid,
            'ownerId' => $this->owner?->id,
            'ownerUsername' => $this->owner?->username,
            'ownerFirstName' => $this->owner?->first_name,
            'ownerLastName' => $this->owner?->last_name,
            'ownerName' => $this->owner?->name,
            'name' => $this->applicationName() ?: "Application #{$this->id}",
            'lixiId' => $this->lixiId() ?: null,
            'externalReference' => $this->source_external_reference,
            'productType' => $details->productType->value,
            'type' => $this->loan?->loan_type,
            'applicationType' => $this->calculation?->application_type,
            'loanType' => $this->calculation?->app_loan_type,
            'brokerage' => $details->brokerageAmountIncGst->toFloat(),
            'status' => $this->status === ApplicationStatus::new() ? ApplicationStatus::draft() : $this->status,
            'closedReason' => $this->closed_reason,
            'purpose' => $this->loan?->lead_purpose,
            'securityType' => $this->securityType(),
            'baseRate' => $details->baseRate ?: null,
            'interestRate' => $details->loanRate ?: null,
            'lenderReference' => $this->loan?->actual_lender_reference,
            'lenderSubmissionReference' => $this->successfulLenderSubmission()?->external_reference,
            'loanAmount' => $details->priceOfPurchases->toFloat(),
            'requiredLoanAmount' => $details->requestedLoanAmount->toFloat(),
            'balloonAmount' => $details->balloonAmount->toFloat(),
            'lender' => $details->lender?->name,
            'financedFees' => $details->totalFinancedFees()->toFloat(),
            'upfrontFees' => $details->totalUpfrontFees()->toFloat(),
            'originationFeeFinanced' => $details->originationFeeFinanced,
            'riskFeeFinanced' => $details->riskFeeFinanced,
            'ppsrFeeFinanced' => $details->ppsrFeeFinanced,
            'otherBankFeeFinanced' => $details->otherBankFeesFinanced,
            'bankFeesFinanced' => $details->establishmentFeeFinanced,
            'deposit' => $details->cashDepositOfPurchases->toFloat(),
            'purchasePrice' => $details->priceOfPurchases->toFloat() ?: null,
            'financedInsurance' => $this->purchases->filter(
                fn (Purchase $purchase) => $purchase->isPolicy() && $purchase->is_financed
            )->sum('purchase_price') ?: null,
            'tradeInValue' => $details->tradeInOfPurchases->toFloat(),
            'repaymentAmount' => $details->regularRepayment->toFloat(),
            'repaymentFrequency' => $details->paymentFrequency->value,
            'loanTerm' => $details->paymentTerm,
            'referrerCommission' => (is_null($this->loan) || ($splitCalculator = SplitCalculator::fromLoan($this->loan)->toMoney())->isZero())
                ? null
                : $splitCalculator->toFloat(),
            'referralId' => "nodifi-{$this->id}",
            'referralAgent' => $this->creditOfficer?->name,
            'originationFee' => $details->originationFee->toFloat(),
            'lenderFees' => $details->totalFees()->toFloat(),
            'rateType' => 'Fixed',
            'writingRate' => $details->loanRate,
            'repaymentType' => 'Principal and Interest',
            'repaymentTerms' => $details->paymentTerms->value,
            'purchases' => PurchaseResource::collection($this->whenLoaded('purchases')),
            'submittedDate' => ($this->target?->isAssister() ? $this->submitted_to_assister_date : $this->submitted_to_lender_date)?->toDateString(),
            'approvalDate' => $this->approval_date?->toDateString(),
            'settlementDate' => $details->settlementDate?->toDateString(),
            'createdAt' => $this->created_at?->toDateString(),
            'updatedAt' => (max($this->updated_at, $this->loan?->updated_at, $this->purchases->max('updated_at')))?->toDateString(),
        ];
    }
}
