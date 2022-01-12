<?php

namespace App\Http\Helpers\JsonApi\Filters;

use App\Http\Helpers\JsonApi\Resources;

class FamAuthFilter extends AuthFilter
{
    private $hasAppThrough;

    protected function getRecords()
    { // what type should this return

        $application = Resources::getClass('applications');
        $applications = $application::allAccessible($this->user);

        $noRecords = [-1];
        $applications = $applications->isNotEmpty() ? array_unique($applications->pluck('id')->toArray()) : $noRecords;

        if ($this->hasAppThrough) {
            return $this->query->whereHas($this->hasAppThrough, function ($query) use ($applications) {
                $query->whereIn('application_id', $applications);
            });
        }

        return $this->query->whereIn('application_id', $applications);
    }

    public function setHasAppThrough($relationship)
    {
        $this->hasAppThrough = $relationship;
    }
}
