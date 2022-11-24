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

        $allPreviousStepsAreValid = $this->allPreviousStepsAreValid();

        $tenant = getCurrentTenantSubDomain();
        $hasHybridOptions = in_array($tenant, [
            HybridOptionTenant::loanmarket()->value,
            HybridOptionTenant::plan()->value,
            HybridOptionTenant::choice()->value,
            HybridOptionTenant::fast()->value,
            HybridOptionTenant::nectar()->value,
        ]);
        
        if ($hasHybridOptions) {
            if ($application->hybrid_tnf === 1 && $allPreviousStepsAreValid) return true;
            
            if($application->isCommercial() && $allPreviousStepsAreValid) return true;

            // by default, submit is disabled to all tenants with hybrid option 
            return false;
        } 
        
        if (!optional($application->target)->isAssister())  return false;

        return $allPreviousStepsAreValid;
        
    }
}
