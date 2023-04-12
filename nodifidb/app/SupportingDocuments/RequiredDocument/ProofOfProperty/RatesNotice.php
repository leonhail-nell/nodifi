<?php

namespace App\SupportingDocuments\RequiredDocument\ProofOfProperty;

use App\Nodifi\Enum\Kinds\Asset;
use App\SupportingDocuments\RequiredDocument\ProofOfProperty;

class RatesNotice extends ProofOfProperty
{
    public function isRequired(): bool
    {
        return in_array($this->owner->asset_kind, [
            Asset::ownerOccupied(),
            Asset::investmentProperty(),
        ]);
    }

    public function key(): string
    {
        return 'proof_of_property.ratesNotice';
    }
}
