<?php

namespace App\Http\Resources\MyCrm;

use App\Nodifi\Enum\Kinds\Purchase;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

/**
 * @mixin \App\Models\Application\Application
 */
class Application extends JsonResource
{
    public function toArray($request) : array
    {
        return [
            'id' => $this->id,
            'guid' => $this->guid,
            'lixi-id' => $this->lixiId(),
            'mycrm-external-id' => $this->myCrmExternalReference(),
            'type' => $this->loan?->loan_type,
            'status' => $this->status,
            'approval-date' => $this->approval_date,
            'settlement-date' => $this->settlement_date,
            'closed-reason' => $this->closed_reason,
            'purpose' => $this->loan?->lead_purpose,
            'security-type' => $this->purchases->first()->kind_id == Purchase::motorVehicle()->value ? $this->purchases->first()->kind->name : $this->purchases->first()->parent->name, // vehicle is a parent but also a selectable category
            'lender-reference' => $this->loan?->actual_lender_reference,
            'lender-submission-reference' => $this->successfulLenderSubmission()?->external_reference,
            'loan-amount' => $this->loan?->actual_total_amount_financed,
            'lender' => $this->loan?->actualLenderQuoteAlgorithm->lender->name,
            'purchase-price' => $this->purchases->sum('purchase_price'),
            'repayment-amount' => $this->loan?->getRepayment(),
            'repayment-frequency' => $this->loan?->actual_payment_frequency,
            'loan-term' => $this->loan?->actual_term_months,
            'referrer-commission' => $this->loan?->actual_partner_split,
            'referral-id' => sprintf('%s-%s', Str::of(tenant()->name)->snake('_')->lower(), $this->id),
            'referral-agent' => $this->creditOfficer?->name,
        ];
    }
}
