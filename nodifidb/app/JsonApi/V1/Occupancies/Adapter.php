<?php

namespace App\JsonApi\V1\Occupancies;

use CloudCreativity\LaravelJsonApi\Eloquent\AbstractAdapter;
use CloudCreativity\LaravelJsonApi\Pagination\StandardStrategy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use App\Http\Helpers\JsonApi\Adapter as Helper;

class Adapter extends AbstractAdapter
{
    private $resource = 'occupancies';

    protected $defaultPagination = ['limit' => 10];
    protected $includePaths = [
        'application',
        'address',
        'person',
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
        parent::__construct(new \App\Models\Application\Occupancy(), $paging);
    }

    /**
     * @param Builder $query
     * @param Collection $filters
     * @return void
     */
    protected function filter($query, Collection $filters)
    {
        Helper::filterFields($this->resource, $query, $filters);
        // $this->filterWithScopes($query, $filters);
    }

    protected function application()
    {
        return $this->belongsTo();
    }

    protected function address()
    {
        return $this->belongsTo();
    }

    protected function person()
    {
        return $this->belongsTo();
    }
}
