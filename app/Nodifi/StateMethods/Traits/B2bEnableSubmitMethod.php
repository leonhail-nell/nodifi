<?php

namespace App\Nodifi\StateMethods\Traits;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\Nodifi\Enum\Values\HybridOptionTenant;

trait B2bEnableSubmitMethod
{
    use AllPreviousStepsAreValidMethod;

    protected function b2bEnableSubmit()
    {
        /** @var Application */
        $application = $this->app;

        $allPreviousStepsAreValid = $this->allPreviousStepsAreValid();

        $tenant = getCurrentTenantSubDomain();
        $hasHybridOptions = in_array($tenant, [
            HybridOptionTenant::loanmarket()->value,
            HybridOptionTenant::plan()->value,
            HybridOptionTenant::choice()->value,
            HybridOptionTenant::fast()->value,
            HybridOptionTenant::byob()->value,
            HybridOptionTenant::nodifi()->value,
            HybridOptionTenant::app()->value,
        ]);

        if ($application->isCommercial() && $allPreviousStepsAreValid) {
            return true;
        }

        if ($hasHybridOptions) {
            if ($application->hybrid_tnf === 1 && $allPreviousStepsAreValid) {
                return true;
            }

            // by default, submit is disabled to all tenants with hybrid option
            return false;
        }

        if (! ($application->target?->equals(ApplicationTarget::assister()) ?: false)) {
            return false;
        }

        return $allPreviousStepsAreValid;
    }
}
