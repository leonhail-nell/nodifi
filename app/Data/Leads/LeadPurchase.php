<?php

declare(strict_types=1);

namespace App\Data\Leads;

use App\Data\Data;
use App\Models\Application\Lead;
use App\Nodifi\Money\Money;

class LeadPurchase extends Data
{
    public function __construct(
        public Money $amount,
        public ?string $nvic = null,
        public ?string $yearOfManufacture = null,
        public ?string $make = null,
        public ?string $model = null,
        public ?string $variant = null,
    ) {
    }

    public static function fromLead(Lead $lead): static
    {
        return new static(
            amount: Money::make($lead->purchase_1_purchase_price),
            nvic: $lead->purchase_1_nvic,
            yearOfManufacture: $lead->purchase_1_year_of_manufacture,
            make: $lead->purchase_1_make,
            model: $lead->purchase_1_model,
            variant: $lead->purchase_1_variant
        );
    }
}
