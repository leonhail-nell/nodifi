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
            'sent_at' => $this->sent_at?->toJSON(),
        ];
    }
}
