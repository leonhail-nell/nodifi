<?php

declare(strict_types=1);

namespace App\Leads\Data\Embr;

use App\Data\Data;
use App\Leads\Data\PersonData;
use App\Leads\Data\PurchaseData;
use App\Models\Application\Lead;

class LeadResponse extends Data
{
    public function __construct(
        public string $id,
        public PersonData $person,
        public PurchaseData $purchase,
        public ?string $notes = null,
    ) {}

    public static function fromLead(Lead $lead): self
    {
        return new self(
            id: $lead->id,
            person: PersonData::from($lead),
            purchase: PurchaseData::from($lead),
            notes: $lead->notes,
        );
    }
}
