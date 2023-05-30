<?php

namespace App\Models\Application\Concerns;

use App\Enums\LoanType;

trait SupportsLoans
{
    public function supports(LoanType $loanType): bool
    {
        return ($this->supported_loans & $loanType->value) === $loanType->value;
    }
}
