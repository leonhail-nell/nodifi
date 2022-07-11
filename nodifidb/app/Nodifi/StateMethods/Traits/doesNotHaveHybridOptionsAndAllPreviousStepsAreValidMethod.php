<?php

namespace App\Nodifi\StateMethods\Traits;

trait doesNotHaveHybridOptionsAndAllPreviousStepsAreValidMethod
{
    use AllPreviousStepsAreValidMethod;

    protected function doesNotHaveHybridOptionsAndAllPreviousStepsAreValid()
    {
        $hasHybridOptions = false;
        $tenant = getCurrentTenant();
        $hybridOptionTenants = [
            'loanmarket',
            'plan',
            'choice',
            'fast'
        ];

        $hasHybridOptions = in_array($tenant, $hybridOptionTenants);
        $allPreviousStepsAreValid = $this->allPreviousStepsAreValid();

        return $hasHybridOptions && $allPreviousStepsAreValid;
        
    }
}
