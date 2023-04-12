<?php

namespace App\SupportingDocuments\RequiredDocument\ProofOfIdentity;

use App\SupportingDocuments\RequiredDocument\ProofOfIdentity;

class Passport extends ProofOfIdentity
{
    public function isRequired(): bool
    {
        return $this->owner->hasPassport();
    }

    public function key(): string
    {
        return 'proof_of_identity.passport';
    }
}
