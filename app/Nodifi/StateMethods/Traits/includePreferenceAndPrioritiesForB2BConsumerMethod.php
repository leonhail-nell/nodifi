<?php

namespace App\Nodifi\StateMethods\Traits;

use App\Nodifi\Enum\Values\HybridOptionTenant;

trait includePreferenceAndPrioritiesForB2BConsumerMethod
{
    protected function includePreferenceAndPrioritiesForB2BConsumer()
    {
        /** @var \App\Models\Application\Application */
        $application = $this->app;

        $tenant = getCurrentTenantSubDomain();
        $hasHybridOptions = in_array($tenant, [
            HybridOptionTenant::loanmarket()->value,
            HybridOptionTenant::plan()->value,
            HybridOptionTenant::choice()->value,
            HybridOptionTenant::fast()->value,
            HybridOptionTenant::nectar()->value,
            HybridOptionTenant::byob()->value,
            HybridOptionTenant::nodifi()->value,
        ]);

        return $hasHybridOptions ? $application->hybrid_tnf !== 1 : true;
    }
}
