<?php

namespace App\Nodifi\StateMethods\Traits;

trait IsApplicationLoanTypeSecuredMethod
{
    protected function isApplicationLoanTypeSecured()
    {
        return $this->app->purchases->first()?->isVendorKnown() ?: false;
    }
}
