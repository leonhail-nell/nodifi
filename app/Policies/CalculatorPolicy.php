<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Application\Calculator;
use App\User;

class CalculatorPolicy extends FamResourcePolicy
{
    public function viewLoanCalculator(User $user, Calculator $calculator): bool
    {
        return $this->hasAccessToLoanCalculator($user, $calculator);
    }

    public function updateLoanCalculator(User $user, Calculator $calculator): bool
    {
        return $this->hasAccessToLoanCalculator($user, $calculator);
    }

    public function deleteLoanCalculator(User $user, Calculator $calculator): bool
    {
        return $this->hasAccessToLoanCalculator($user, $calculator);
    }

    private function hasAccessToLoanCalculator(User $user, Calculator $calculator): bool
    {
        return $calculator->user?->id === $user->id &&
            $calculator->isAmortisationCalculator() &&
            is_null($calculator->application);
    }
}
