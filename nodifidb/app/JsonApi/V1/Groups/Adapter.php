<?php

namespace App\JsonApi\V1\Groups;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Group;
use CloudCreativity\LaravelJsonApi\Eloquent\AbstractAdapter;
use CloudCreativity\LaravelJsonApi\Pagination\StandardStrategy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use App\Http\Helpers\JsonApi\Adapter as Helper;

class Adapter extends AbstractAdapter
{
    private $resource = 'groups';

    protected $defaultPagination = ['limit' => 10];
    protected $includePaths = [
        'users',
    ];

    /**
     * Mapping of JSON API attribute field names to model keys.
     *
     * @var array
     */
    protected $attributes = [];

    /**
     * Mapping of JSON API filter names to model scopes.
     *
     * @var array
     */
    protected $filterScopes = [];

    /**
     * Adapter constructor.
     *
     * @param StandardStrategy $paging
     */
    public function __construct(StandardStrategy $paging)
    {
        parent::__construct(new \App\Models\Application\Group(), $paging);
    }

    /**
     * @param Builder $query
     * @param Collection $filters
     * @return void
     */
    protected function filter($query, Collection $filters)
    {
        $resources = new Resources();
        $query = $resources->groupedResult($query, new Group());

        Helper::filterFields($this->resource, $query, $filters);
        // $this->filterWithScopes($query, $filters);
    }

    protected function users()
    {
        return $this->hasMany();
    }

    protected function applications()
    {
        return $this->hasMany();
    }

    public function creating(Group $group, $resource)
    {
        $group->created_by_user_id = \request()->user()->id;
    }
}
