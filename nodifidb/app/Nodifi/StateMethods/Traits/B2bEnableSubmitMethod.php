<?php

namespace App\Nodifi\StateMethods\Traits;

use Log;

trait B2bEnableSubmitMethod
{
    use AllPreviousStepsAreValidMethod;

    protected function b2bEnableSubmit()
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

        $result = !$hasHybridOptions && $allPreviousStepsAreValid;

        Log::debug('b2bEnableSubmit', [
            'result' => $result,
            'tenant'=> $tenant,
            'hasHybridOptions'=> $hasHybridOptions, 
            'allPreviousStepsAreValid'=> $allPreviousStepsAreValid
        ]);

        return $result;
        
    }
}
