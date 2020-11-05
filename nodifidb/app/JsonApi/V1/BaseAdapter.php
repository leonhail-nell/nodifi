<?php

namespace App\JsonApi\V1;

use CloudCreativity\LaravelJsonApi\Eloquent\AbstractAdapter;
use CloudCreativity\LaravelJsonApi\Pagination\StandardStrategy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use App\Http\Helpers\JsonApi\AdapterHelpers as Helper;
use App\Http\Helpers\JsonApi\Resources;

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
        $this->queryByAuth($query);

        Helper::filterFields($this->resourceType, $query, $filters);
    }

    private function queryByAuth($query)
    {
        $related = Resources::getRelated($this->resourceType);
        $isApplication = $this->resourceType == 'applications';

        if ($isApplication || in_array('application', array_keys($related)))
        {
            $application = Resources::getModel('applications');

            $myApps = $application->myApps();

            $applicationIdField = $isApplication ? 'id' : 'application_id';

            $query->whereIn($applicationIdField, $myApps->pluck('id')->toArray());
        }
    }
}
