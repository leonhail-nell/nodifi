<?php

namespace App\Http\Resources\MyCRM;

use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\NormalisePaymentFrequency;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

/**
 * @mixin \App\Models\Application\Application
 */
class Application extends JsonResource
{
    public function toArray($request)
    {
        $this->load(['purchases', 'loan']);

        return [
            'id' => $this->id,
            'guid' => $this->guid,
            'lixi-id' => $this->lixiId(),
            'loan-scenario-id' => $this->loanScenario(),
            'type' => $this->loan->loan_type,
            'status' => $this->status,
            'approval-date' => '', // new field on application from salesforce
            'settlement-date' => '', // new field on application from salesforce
            'closed-reason' => '', // new field on application from salesforce
            'purpose' => $this->loan->lead_purpose,
            'security-type' => $this->loan->kind_id == '9-2' ? $this->loan->kind->name : $this->loan->kind->parent->name, // vehicle is a parent but also a selectable category
            'lender-reference' => $this->loan->actual_lender_reference,
            'lender-submission-reference' => $this->successfulLenderSubmission->external_reference ?? '',
            'loan-amount' => $this->loan->actual_total_amount_financed,
            'lender' => $this->loan->actualLenderQuoteAlgorithm->lender->name,
            'purchase-price' => $this->purchases->sum('purchase_price'),
            'repayment-amount' => NormalisePaymentFrequency::make(Frequency::monthly(), $this->loan->actual_monthly_payments)->to($this->loan->actual_payment_frequency),
            'repayment-frequency' => $this->loan->actual_payment_frequency,
            'loan-term' => $this->loan->actual_term_months,
            'referrer-commission' => $this->loan->actual_partner_split,
            'referral-id' => strtolower(sprintf('%s-%s', Str::of(tenant()->name)->snake('_'), $this->id)),
            'referral-agent' => $this->credit_officer_name,
        ];
    }
}
