<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Resources;

use App\Models\Application\Purchase;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Purchase
 */
class PurchaseResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'description' => $this->formatted_description,
            'price' => $this->purchase_price,
            'deposit' => $this->cash_deposit,
            'tradeInAmount' => $this->trade_in_amount,
            'payout' => $this->payout_amount,
            'requiredLoanAmount' => $this->required_loan_amount,
            'securityType' => $this->securityType(),
        ];
    }
}
