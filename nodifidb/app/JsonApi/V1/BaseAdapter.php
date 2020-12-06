<?php

namespace App\JsonApi\V1;

use CloudCreativity\LaravelJsonApi\Eloquent\AbstractAdapter;
use CloudCreativity\LaravelJsonApi\Pagination\StandardStrategy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use App\Http\Helpers\JsonApi\AdapterHelpers as Helper;
use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;
use Illuminate\Database\Eloquent\Model;
use Neomerx\JsonApi\Contracts\Encoder\Parameters\EncodingParametersInterface;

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
     * Hydrate related models after the primary record has been persisted.
     *
     * @param Model $record
     * @param ResourceObject $resource
     * @param EncodingParametersInterface $parameters
     */
    protected function fillRelated(
        $record,
        ResourceObject $resource,
        EncodingParametersInterface $parameters
    ) {
        $relationships = $resource->getRelationships();
        $changed = false;

        // dd($relationships);

        foreach ($relationships as $field => $value) {
            /** Skip any fields that are not fillable. */
            if ($this->isNotFillable($field, $record)) {
                continue;
            }

            /** Skip any fields that are not relations */
            if (!$this->isRelation($field)) {
                continue;
            }

            $relation = $this->getRelated($field);

            if ($this->requiresPrimaryRecordPersistence($relation)) {
                $relation->update($record, $value, $parameters);
                $changed = true;
            }
        }

        /** If there are changes, we need to refresh the model in-case the relationship has been cached. */
        if ($changed) {
            $record->refresh();
        }
    }

    /**
     * @param Builder $query
     * @param Collection $filters
     * @return void
     */
    protected function filter($query, Collection $filters)
    {
        $this->filterFamResource($query);

        // child classes can declare this filterSelf to have their own resource filtering logic
        if (method_exists($this, 'filterSelf')) {
            $this->{'filterSelf'}($query);
        }

        Helper::filterFields($this->resourceType, $query, $filters);
    }

    private function filterFamResource($query)
    {
        $isApplication = $this->resourceType == 'applications';
        $related = Resources::getRelated($this->resourceType);

        if ($isApplication || in_array('application', array_keys($related)))
        {
            $application = Resources::getModel('applications');

            $myApps = $application->myApps();

            $applicationIdField = $isApplication ? 'id' : 'application_id';

            $query->whereIn($applicationIdField, $myApps->pluck('id')->toArray());
        }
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
