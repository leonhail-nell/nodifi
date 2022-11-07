<?php

namespace App\Nodifi\StateMethods\Traits;

use App\Nodifi\Enum\Values\HybridOptionTenant;


trait includeReferencesForB2BConsumerBidMethod
{

    protected function includeReferencesForB2BConsumerBid()
    {
        
        /** @var \App\Models\Application\Application */
        $application    = $this->app;
        return $application->hybrid_tnf == 1;

    }
}
