<?php

declare(strict_types=1);

namespace App\Data;

use App\Data\Leads\LeadPerson;
use App\Data\Leads\LeadPurchase;
use App\Models\Application\Lead;

class LeadData extends Data
{
    public function __construct(
        public string $id,
        public LeadPerson $person,
        public LeadPurchase $purchase,
        public ?string $notes = null,
    ) {
    }

    public static function fromLead(Lead $lead): static
    {
        return new static(
            id: $lead->id,
            person: LeadPerson::from($lead),
            purchase: LeadPurchase::from($lead),
            notes: $lead->notes,
        );
    }
}
