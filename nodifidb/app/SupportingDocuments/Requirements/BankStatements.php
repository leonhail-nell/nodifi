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

    public function category(): string
    {
        return 'bank_statement';
    }

    public function requirements(): Collection
    {
        return collect()
            ->when(
                $this->person->incomes->filter->isCentrelink()->isNotEmpty(),
                fn (Collection $requirements) => $requirements->merge([
                    'Centrelink Statements' => __('supportingDocuments.description.statement.centrelink'),
                ])
            )
            ->when(
                $this->person->application->loan->isUnsecured(),
                fn (Collection $requirements) => $requirements->merge([
                    'unsecured' => __('supportingDocuments.description.statement.unsecuredLoan'),
                ])
            );
    }
}
