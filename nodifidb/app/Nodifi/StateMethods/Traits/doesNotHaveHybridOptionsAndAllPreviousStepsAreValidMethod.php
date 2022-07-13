<?php

namespace App\Nodifi\StateMethods\Traits;

use Log;

trait doesNotHaveHybridOptionsAndAllPreviousStepsAreValidMethod
{
    use AllPreviousStepsAreValidMethod;

    protected function doesNotHaveHybridOptionsAndAllPreviousStepsAreValid()
    {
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

        Log::debug('doesNotHaveHybridOptionsAndAllPreviousStepsAreValid', [
            'tenant'=> $tenant,
            'hasHybridOptions'=> $hasHybridOptions, 
            'allPreviousStepsAreValid'=> $allPreviousStepsAreValid
        ]);

        return !$hasHybridOptions && $allPreviousStepsAreValid;
        
    }
}
