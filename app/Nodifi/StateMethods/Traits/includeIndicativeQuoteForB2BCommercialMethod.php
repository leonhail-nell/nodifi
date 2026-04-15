<?php

namespace App\Nodifi\StateMethods\Traits;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\HybridOptionTenant;

trait includeIndicativeQuoteForB2BCommercialMethod
{
    protected function includeIndicativeQuoteForB2BCommercial()
    {
        /** @var Application */
        $application = $this->app;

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

        return $hasHybridOptions ? $application->hybrid_tnf !== 1 : true;
    }
}
