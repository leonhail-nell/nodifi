<?php

namespace App\JsonApi\V1\Blocks;

use CloudCreativity\LaravelJsonApi\Eloquent\AbstractAdapter;
use CloudCreativity\LaravelJsonApi\Pagination\StandardStrategy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class Adapter extends AbstractAdapter
{
    protected $defaultPagination = ['limit' => 10];
    protected $includePaths = [];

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
        parent::__construct(new \App\Models\Flex\Block(), $paging);
    }

    /**
     * @param Builder $query
     * @param Collection $filters
     * @return void
     */
    protected function filter($query, Collection $filters)
    {
        $this->filterWithScopes($query, $filters);
    }

    protected function settings()
    {
        return $this->hasMany();
    }
    protected function step()
    {
        return $this->belongsTo();
    }
    protected function component()
    {
        return $this->belongsTo();
    }
    protected function space()
    {
        return $this->belongsTo();
    }
    protected function subscriptions()
    {
        return $this->hasMany();
    }
}
