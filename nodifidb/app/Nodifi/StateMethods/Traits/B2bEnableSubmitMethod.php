<?php

namespace App\Nodifi\StateMethods\Traits;
use App\Nodifi\Enum\Values\HybridOptionTenant;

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
        $hasHybridOptions = in_array($tenant, [
            HybridOptionTenant::loanmarket()->value,
            HybridOptionTenant::plan()->value,
            HybridOptionTenant::choice()->value,
            HybridOptionTenant::fast()->value,
            HybridOptionTenant::nectar()->value,
        ]);
       
        $allPreviousStepsAreValid = $this->allPreviousStepsAreValid();

        $result = !$hasHybridOptions && $allPreviousStepsAreValid;

        return $result;
        
    }
}
