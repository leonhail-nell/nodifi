<?php

declare(strict_types=1);

namespace App\Features;

use App\User;

class FinancialAnalysisCommentary
{
    public function resolve(User $user): bool
    {
        return false;
    }
}
