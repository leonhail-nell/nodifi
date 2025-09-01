<?php

namespace App\Http\Resources\MyCrm;

use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\SplitCalculator;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

/**
 * @mixin \App\Models\Application\Application
 */
class Application extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'guid' => $this->guid,
            'owner-user-id' => $this->owner_user_id,
            'lixi-id' => $this->lixiId(),
            'mycrm-external-id' => $this->myCrmExternalReference(),
            'type' => $this->loan->loan_type,
            'application-type' => $this->calculation?->application_type,
            'loan-type' => $this->calculation?->app_loan_type,
            'brokerage' => $this->loan->actual_broker_commission_inc_gst,
            'status' => $this->status === ApplicationStatus::new() ? ApplicationStatus::draft() : $this->status,
            'submitted-date' => ($this->target?->isAssister() ? $this->submitted_to_assister_date : $this->submitted_to_lender_date)?->toDateString(),
            'approval-date' => $this->approval_date?->toDateString(),
            'settlement-date' => $this->settlement_date?->toDateString(),
            'closed-reason' => $this->closed_reason,
            'purpose' => $this->loan->lead_purpose,
            'security-type' => $this->securityType(),
            'lender-reference' => $this->loan->actual_lender_reference,
            'lender-submission-reference' => $this->successfulLenderSubmission()?->external_reference,
            'loan-amount' => $this->loan->actual_total_amount_financed,
            'required-loan-amount' => $this->loan->actual_required_loan_amount,
            'balloon-amount' => $this->loan->actual_balloon,
            'lender' => $this->loan->actualLender?->slug,
            'purchase-price' => $this->purchases->sum('purchase_price') ?: null,
            'repayment-amount' => $this->loan->getRepayment() ?: null,
            'repayment-frequency' => $this->repaymentFrequency(),
            'loan-term' => $this->loan->actual_term_months ?: null,
            'referrer-commission' => (is_null($this->loan) || ($splitCalculator = SplitCalculator::fromLoan($this->loan)->toMoney())->isZero())
                ? null
                : $splitCalculator->toFloat(),
            'referral-id' => sprintf('%s-%s', Str::of(tenant()->name)->replace(' ', '')->lower(), $this->id),
            'referral-agent' => $this->creditOfficer?->name,
            'origination-fee' => $this->loan->actual_broker_fee,
            'lender-fees' => $this->loan->actual_bank_fees + $this->loan->actual_ppsr_fee + $this->loan->actual_risk_fee,
            'rate-type' => 'Fixed',
            'base-rate' => $this->loan->actual_base_rate,
            'writing-rate' => $this->loan->actual_customer_rate,
            'repayment-type' => 'Principal and Interest',
            'repayment-terms' => $this->loan->actual_repayment_terms ?? 'In Arrears',
            'purchases' => $this->purchases->map(fn (Purchase $p) => [
                'id' => $p->id,
                'description' => $p->formatted_description,
                'price' => $p->purchase_price,
                'deposit' => $p->cash_deposit,
                'trade-in-amount' => $p->trade_in_amount,
                'payout' => $p->payout_amount,
                'required-loan-amount' => $p->required_loan_amount,
                'security-type' => $p->securityType(),
            ]),
            'updated-at' => (max($this->updated_at, $this->loan->updated_at, $this->purchases->max('updated_at')))?->toDateString(),
        ];
    }

    private function repaymentFrequency(): ?string
    {
        return match ($this->loan?->actual_payment_frequency) {
            Frequency::structured()->value => (string) Frequency::monthly()->value,
            default => $this->loan->actual_payment_frequency,
        };
    }
}
