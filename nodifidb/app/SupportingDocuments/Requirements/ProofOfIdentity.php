<?php

declare(strict_types=1);

namespace App\SupportingDocuments\Requirements;

use App\SupportingDocuments\Requirement;
use Illuminate\Support\Collection;

class ProofOfIdentity extends Requirement
{
    public function requirements(): Collection
    {
        return collect()
            ->mergeWhen($this->person->hasDriversLicence(), $this->require('driversLicence'))
            ->mergeWhen($this->person->hasMedicare(), $this->require('medicare'))
            ->mergeWhen($this->person->hasPassport(), $this->require('passport'))
            ->mergeWhen($this->person->hasOtherCitizenship(), $this->require('citizenship'));
    }
}
