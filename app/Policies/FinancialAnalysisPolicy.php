<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Application\Calculator;
use App\Models\Application\FinancialAnalysis;
use App\User;

class FinancialAnalysisPolicy
{
    public function view(User $user, FinancialAnalysis $financialAnalysis): bool
    {
        return $user->can('view', $financialAnalysis->calculator);
    }

    public function create(User $user, Calculator $calculator): bool
    {
        return $user->can('update', $calculator);
    }

    public function update(User $user, FinancialAnalysis $financialAnalysis): bool
    {
        return $user->can('update', $financialAnalysis->calculator);
    }

    public function delete(User $user, FinancialAnalysis $financialAnalysis): bool
    {
        return $user->can('delete', $financialAnalysis->calculator);
    }
}
