<?php

namespace App\SupportingDocuments\RequiredDocument\ProofOfIncome;

use App\Models\Application\Asset;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\ApplicationType;
use App\SupportingDocuments\RequiredDocument\ProofOfIncome;

class CertifiedTrustDeed extends ProofOfIncome
{
    public function __construct(
        protected Asset|Person $owner,
        protected ?Person $primaryPerson = null
    ) {
    }

    public function isRequired(): bool
    {
        if (! $this->owner->is($this->primaryPerson)) {
            return false;
        }

        return in_array($this->owner->application->calculation?->application_type, [
            ApplicationType::commercialTrustIndividualTrustee(),
            ApplicationType::commercialTrustCompanyTrustee(),
        ]);
    }

    public function key(): string
    {
        return 'proof_of_income.certifiedTrustDeed';
    }
}
