<?php

namespace App\SupportingDocuments\Requirements;

use App\SupportingDocuments\Requirement;
use Illuminate\Support\Collection;

class BankStatements extends Requirement
{
    public function name(): string
    {
        return 'Bank Statements';
    }

    public function requirements(): Collection
    {
        return collect()
            ->when(
                $this->person->incomes->filter->isCentrelink()->isNotEmpty(),
                fn (Collection $requirements) => $requirements->merge([
                    $this->label('centrelink') => $this->description('centrelink'),
                ])
            )
            ->when(
                $this->person->application->loan->isUnsecured(),
                fn (Collection $requirements) => $requirements->merge([
                    $this->label('unsecuredLoan') => $this->description('unsecuredLoan'),
                ])
            );
    }
}
