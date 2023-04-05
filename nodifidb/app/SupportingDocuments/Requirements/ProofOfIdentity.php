<?php

namespace App\SupportingDocuments\Requirements;

use App\SupportingDocuments\Requirement;
use Illuminate\Support\Collection;

class ProofOfIdentity extends Requirement
{
    public function requirements(): Collection
    {
        return collect()
            ->when(
                $this->person->hasDriversLicence(),
                fn (Collection $requirements) => $requirements->merge($this->require('driversLicence'))
            )
            ->when(
                $this->person->hasMedicare(),
                fn (Collection $requirements) => $requirements->merge($this->require('medicare'))
            )
            ->when(
                $this->person->hasPassport(),
                fn (Collection $requirements) => $requirements->merge($this->require('passport'))
            )
            ->when(
                $this->person->hasOtherCitizenship(),
                fn (Collection $requirements) => $requirements->merge($this->require('citizenship'))
            );
    }
}
