<?php

namespace App\SupportingDocuments\RequiredDocument\ProofOfIdentity;

use App\SupportingDocuments\RequiredDocument\ProofOfIdentity;

class DriversLicence extends ProofOfIdentity
{
    public function isRequired(): bool
    {
        return $this->owner->hasDriversLicence();
    }

    public function key(): string
    {
        return 'proof_of_identity.driversLicence';
    }
}
