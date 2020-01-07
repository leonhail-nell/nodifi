<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Helpers\GroupTenantHelpers;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\User;

class Resources
{
    protected $groupIds = [];

    public function __construct()
    {
        if(request()->user() && isset(request()->user()->groups)) {
            $this->groupIds = request()->user()->groups()->get()->map(function($item, $key) {
                return $item->id;
            })->toArray();
        }
    }

    public function groupedResult($query, $model)
    {
        if(count($this->groupIds) > 0) {
            $query = $this->query($query, $model, $this->groupIds);
        }

        return $query;
    }

    private function query($query, $model, $groupIds)
    {
        if($model instanceof Application)
            $query = $query->whereIn('group_id', $groupIds);
        elseif($model instanceof User)
            $query = $query->whereHas('groups', function($q) use ($groupIds) { $q->whereIn('group_id', $groupIds); });
        elseif($model instanceof Group)
            $query = $query->whereIn('id', $groupIds);

        return $query;
    }
}
