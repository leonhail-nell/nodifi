<?php

namespace App\SupportingDocuments\Requirements;

use App\SupportingDocuments\Requirement;
use Illuminate\Support\Collection;

class ProofOfIdentity extends Requirement
{
    public function name(): string
    {
        return 'Proof of Identity';
    }

    public function requirements(): Collection
    {
        return collect()
            ->when($this->person->hasDriversLicence(), fn (Collection $requirements) => $requirements->merge([
                $this->label('driversLicence') => $this->description('driversLicence'),
            ]))
            ->when($this->person->hasMedicare(), fn (Collection $requirements) => $requirements->merge([
                $this->label('medicare') => $this->description('medicare'),
            ]))
            ->when($this->person->hasPassport(), fn (Collection $requirements) => $requirements->merge([
                $this->label('passport') => $this->description('passport'),
            ]))
            ->when($this->person->hasOtherCitizenship(), fn (Collection $requirements) => $requirements->merge([
                $this->label('citizenship') => $this->description('citizenship'),
            ]));
    }
}
