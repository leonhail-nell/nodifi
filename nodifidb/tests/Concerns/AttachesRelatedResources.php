<?php

namespace Tests\Concerns;

use App\Models\Application\Application;
use App\Models\Application\BidLender;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait AttachesRelatedResources
{
    protected function attachBidLenders(Application $application): BidLender
    {
        /** @var \App\Models\Application\Bid $bid */
        $bid = $application->bid()->save(
            FactoryHelpers::factory('bids')->make()
        );

        return $bid->bidLenders()->save(
            FactoryHelpers::factory('bid-lenders')->make()
        );
    }

    protected function attachRelationship(
        string $resource,
        string $relationship,
        ?Application $application = null
    ): Model {
        $application ??= $this->application;
        $override = 'attach'.Str::studly($relationship);

        if (method_exists($this, $override)) {
            return $this->{$override}($application);
        }

        return $application->{$relationship}()->save(
            FactoryHelpers::factory($resource)->make()
        );
    }
}
