<?php

namespace App\SupportingDocuments\RequiredDocument\ProofOfIdentity;

use App\SupportingDocuments\RequiredDocument\ProofOfIdentity;

class MedicareCard extends ProofOfIdentity
{
    public function isRequired(): bool
    {
        return $this->owner->hasMedicare();
    }

    public function key(): string
    {
        return 'proof_of_identity.medicare';
    }
}
