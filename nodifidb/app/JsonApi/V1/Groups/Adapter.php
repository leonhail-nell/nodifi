<?php

namespace App\JsonApi\V1\Groups;

use App\JsonApi\V1\BaseAdapter;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Group;
use Illuminate\Support\Collection;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'groups';

    // overwrote this because of custom process
    protected function filter($query, Collection $filters)
    {
        $resources = new Resources();
        $query = $resources->groupedResult($query, new Group());

        $this->filterWithScopes($query, $filters);
    }

    public function creating(Group $group, $resource)
    {
        $group->created_by_user_id = \request()->user()->id;
    }

    protected function users()
    {
        return $this->hasMany();
    }

    protected function applications()
    {
        return $this->hasMany();
    }
}
