<?php

namespace App\Nodifi\StateMethods\Traits;

use Log;

trait B2bEnableSubmitMethod
{
    use AllPreviousStepsAreValidMethod;

    protected function b2bEnableSubmit()
    {

        /** @var \App\Models\Application\Application */
        $application    = $this->app;
        if (!optional($application->target)->isAssister()) {
            return false;
        }

        $hasHybridOptions = false;
        $tenant = getCurrentTenantSubDomain();
        $hybridOptionTenants = [
            'loanmarket',
            'plan',
            'choice',
            'fast'
        ];

        $hasHybridOptions = in_array($tenant, $hybridOptionTenants);
        $allPreviousStepsAreValid = $this->allPreviousStepsAreValid();

        $result = !$hasHybridOptions && $allPreviousStepsAreValid;

        return $result;
        
    }
}
