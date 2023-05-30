<?php

namespace App\Models\Application\Concerns;

use App\Enums\LoanType;
use Illuminate\Contracts\Database\Eloquent\Builder;

trait SupportsLoans
{
    public function supports(LoanType $loanType): bool
    {
        return ($this->supported_loans & $loanType->value) === $loanType->value;
    }

    public function scopeSupports(Builder $query, LoanType $loanType): void
    {
        $query->whereRaw('supported_loans & ? = ?', [
            $loanType->value,
            $loanType->value,
        ]);
    }
}
