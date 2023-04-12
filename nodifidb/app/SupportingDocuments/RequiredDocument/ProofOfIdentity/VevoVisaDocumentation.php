<?php

namespace App\SupportingDocuments\RequiredDocument\ProofOfIdentity;

use App\SupportingDocuments\RequiredDocument\ProofOfIdentity;

class VevoVisaDocumentation extends ProofOfIdentity
{
    public function isRequired(): bool
    {
        return $this->owner->hasOtherCitizenship();
    }

    public function key(): string
    {
        return 'proof_of_identity.citizenship';
    }
}
