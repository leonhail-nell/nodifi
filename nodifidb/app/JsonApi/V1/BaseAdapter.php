<?php

namespace App\JsonApi\V1;

use CloudCreativity\LaravelJsonApi\Eloquent\AbstractAdapter;
use CloudCreativity\LaravelJsonApi\Pagination\StandardStrategy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use App\Http\Helpers\JsonApi\AdapterHelpers as Helper;
use App\Http\Helpers\JsonApi\Filters\AuthFilter;
use App\Http\Helpers\JsonApi\Filters\ComplexFilter;
use App\Http\Helpers\JsonApi\Resources;

use App\JsonApi\V1\HasMany;

class BaseAdapter extends AbstractAdapter
{
    protected $resourceType = '';

    protected $defaultPagination = [
        'size' => 15,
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

    //  https://laravel-json-api.readthedocs.io/en/latest/fetching/inclusion/#eager-loading
    protected $includePaths = [];

    public function __construct(StandardStrategy $paging)
    {
        $model = Resources::getClass($this->resourceType);
        parent::__construct(new $model(), $paging);

        $this->includePaths = Helper::getIncludePaths($this->resourceType);
    }

    /**
     * @param Builder $query
     * @param Collection $filters
     * @return void
     */
    protected function filter($query, Collection $filters)
    {
        $this->authFilter($query);
        (new ComplexFilter($this->resourceType, $query, $filters))->run();

        Helper::filterFields($this->resourceType, $query, $filters);
        Helper::filterRelationships($this->resourceType, $query, $filters);
    }

    protected function authFilter($query) {
        return (new AuthFilter($this->resourceType, $query))->run();
    }

    /**
     * @param string|null $modelKey
     * @return HasMany
     */
    protected function hasMany($modelKey = null)
    {
        return new HasMany($modelKey ?: $this->guessRelation()); // uses our own HasMany class
    }

    /**
     * @return string
     */
    protected function guessRelation()
    {
        list($one, $two, $caller) = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 3);

        return $this->modelRelationForField($caller['function']);
    }
}
