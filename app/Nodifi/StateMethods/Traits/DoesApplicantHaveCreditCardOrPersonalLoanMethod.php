<?php

declare(strict_types=1);

namespace App\Nodifi\StateMethods\Traits;

trait DoesApplicantHaveCreditCardOrPersonalLoanMethod
{
    protected function doesApplicantHaveCreditCardOrPersonalLoanMethod()
    {
        return $this->app->primaryApplicant()?->hasCreditCard() || $this->app->primaryApplicant()?->hasPersonalLoan();
    }
}
