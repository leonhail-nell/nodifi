<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Nodifi\Money\Money;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Application\CreditProposalDisclosure
 */
class CreditProposalDisclosureResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'status' => $this->status->name,
            'tmd_client_fit' => $this->tmd_client_fit,
            'tmd_client_recommendation_reason' => $this->tmd_client_recommendation_reason,
            'referral' => $this->when($this->referral_payment, [
                'partner_name' => $this->referral_partner_name,
                'fee_estimate' => Money::make($this->referral_fee_estimate)->toDollars(),
            ]),
            'client_budgeted_monthly_repayment' => $this->client_budgeted_monthly_repayment,
            'client_lender_preference' => $this->client_lender_preference,
            'why_this_lender' => $this->why_this_lender,
            'looking_for' => $this->looking_for,
            'priorities' => $this->priorities,
            'needs_objectives' => $this->needs_objectives,
            'other_priorities' => $this->other_priorities,
            'client_additional_payments' => $this->client_additional_payments,
            'client_settlement' => $this->client_settlement,
            'sent_at' => $this->sent_at?->toJSON(),
            'lender_name' => $this->lender?->name ?: $this->lender_name,
        ];
    }
}
