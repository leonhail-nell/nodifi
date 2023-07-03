<?php

namespace App\Nodifi\StateMethods\Traits;

trait IsApplicantHasCreditCardExpenseMethod
{
    protected function isApplicantHasCreditCardExpenseMethod()
    {
        return $this->app->primaryApplicant()->hasCreditCard() ?: false;
    }
}
