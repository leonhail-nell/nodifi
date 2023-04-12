<?php

declare(strict_types=1);

namespace App\SupportingDocuments\Requirements;

use App\SupportingDocuments\RequiredDocument\ProofOfIdentity\DriversLicence;
use App\SupportingDocuments\RequiredDocument\ProofOfIdentity\MedicareCard;
use App\SupportingDocuments\RequiredDocument\ProofOfIdentity\Passport;
use App\SupportingDocuments\RequiredDocument\ProofOfIdentity\VevoVisaDocumentation;
use App\SupportingDocuments\Requirement;
use Illuminate\Support\Collection;

class ProofOfIdentity extends Requirement
{
    public function requirements(): Collection
    {
        return collect()
            ->mergeWhen(($document = DriversLicence::fromRequirement($this))->isRequired(), $document)
            ->mergeWhen(($document = MedicareCard::fromRequirement($this))->isRequired(), $document)
            ->mergeWhen(($document = Passport::fromRequirement($this))->isRequired(), $document)
            ->mergeWhen(($document = VevoVisaDocumentation::fromRequirement($this))->isRequired(), $document);
    }
}
