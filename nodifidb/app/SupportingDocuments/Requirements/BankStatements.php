<?php

namespace App\SupportingDocuments\Requirements;

use App\SupportingDocuments\Requirement;
use Illuminate\Support\Collection;

class BankStatements extends Requirement
{
    public function requirements(): Collection
    {
        return collect()
            ->when(
                $this->person->incomes->filter->isCentrelink()->isNotEmpty(),
                fn (Collection $requirements) => $requirements->merge($this->require('centrelink'))
            )
            ->when(
                $this->person->application->loan->isUnsecured(),
                fn (Collection $requirements) => $requirements->merge($this->require('unsecuredLoan'))
            );
    }
}
