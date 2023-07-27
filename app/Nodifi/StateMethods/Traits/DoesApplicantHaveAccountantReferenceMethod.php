<?php

declare(strict_types=1);

namespace App\Nodifi\StateMethods\Traits;

trait DoesApplicantHaveAccountantReferenceMethod
{
    protected function doesApplicantHaveAccountantReference()
    {
        return ($this->app->incomes->first->isSelfEmployed()
            && $this->app->references->first->isAccountant()) ?: false;
    }
}
