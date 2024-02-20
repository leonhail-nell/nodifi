<?php

namespace Tests\Concerns;

use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\BidLender;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait AttachesRelatedResources
{
    protected ?Application $application;

    protected function attachBidLenders(Application $application): BidLender
    {
        /** @var \App\Models\Application\Bid $bid */
        $bid = $application->bid()->save(
            Bid::factory()->make()
        );

        return $bid->bidLenders()->save(
            BidLender::factory()->make()
        );
    }

    protected function attachRelationship(
        string $resource,
        string $relationship,
        ?Application $application,
        string $model,
    ): Model {
        $application ??= $this->application;
        $override = 'attach'.Str::studly($relationship);

        if (method_exists($this, $override)) {
            return $this->{$override}($application);
        }

        return $application->{$relationship}()->save(
            $model::factory()->make()
        );
    }
}
