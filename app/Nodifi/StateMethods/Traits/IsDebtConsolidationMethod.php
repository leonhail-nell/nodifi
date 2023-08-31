<?php

declare(strict_types=1);

namespace App\Nodifi\StateMethods\Traits;

trait IsDebtConsolidationMethod
{
    protected function isDebtConsolidationMethod()
    {
        return $this->app->loan->loan_purpose == 'Debt Consolidation';
    }
}
