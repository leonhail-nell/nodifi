<?php

namespace App\Nodifi\StateMethods\Traits;

use App\Models\Application\Application;

trait includeReferencesForB2BConsumerBidMethod
{
    protected function includeReferencesForB2BConsumerBid()
    {
        /** @var Application */
        $application = $this->app;

        return $application->hybrid_tnf == 1;
    }
}
