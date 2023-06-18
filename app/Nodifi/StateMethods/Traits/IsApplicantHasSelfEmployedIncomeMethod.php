<?php

namespace App\Nodifi\StateMethods\Traits;

trait IsApplicantHasSelfEmployedIncomeMethod
{
    protected function isApplicantHasSelfEmployedIncome()
    {
        return $this->app->incomes->filter->isSelfEmployed()->values()->isNotEmpty() ?: false;
    }
}
