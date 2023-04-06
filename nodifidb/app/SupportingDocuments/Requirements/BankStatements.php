<?php

declare(strict_types=1);

namespace App\SupportingDocuments\Requirements;

use App\SupportingDocuments\Requirement;
use Illuminate\Support\Collection;

class BankStatements extends Requirement
{
    public function requirements(): Collection
    {
        return collect()
            ->mergeWhen($this->person->incomes->filter->isCentrelink()->isNotEmpty(), $this->require('centrelink'))
            ->mergeWhen($this->person->application->loan->isUnsecured(), $this->require('unsecuredLoan'));
    }
}
