<?php

namespace App\JsonApi\V1;

use CloudCreativity\LaravelJsonApi\Eloquent\AbstractAdapter;
use CloudCreativity\LaravelJsonApi\Pagination\StandardStrategy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use App\Http\Helpers\JsonApi\AdapterHelpers as Helper;
use App\Http\Helpers\JsonApi\Filter;
use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;

use App\JsonApi\V1\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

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
        $this->filterFamResource($query);

        Resources::filterToLevel($this->resourceType, $query);

        (new Filter($this->resourceType, $query, $filters))->run();

        Helper::filterFields($this->resourceType, $query, $filters);
        Helper::filterRelationships($this->resourceType, $query, $filters);
    }

    protected function filterFamResource($query)
    {
        $authUser = Auth::user();

        $related = Resources::getRelated($this->resourceType);

        if (in_array('application', array_keys($related)))
        {
            /**
             * note:
             * * if user can read all records of a resource, do not filter out
             */
            if ($authUser && $authUser->canRead('all', $this->resourceType)) return;

            $appIds = [-1]; // default, no records
            $applications = Resources::getClass('applications');

            /**
             * note:
             * * If Base (role) has permission to access guest resources
             * * THEN Include guest apps
             */
            if (Resources::hasBasePermissions('read', $this->resourceType, 'guest')) {

                $guids = getMiddlewareData('GuestAppValidation');
                $appIds = $applications::guestApps()->whereIn('guid', $guids)->pluck('id')->toArray();
            }

            /**
             * note:
             * * If authenticated user can access own, also get own apps
             */
            if ($authUser && $authUser->canRead('organisation', $this->resourceType)) {

                $authUserOrg = $authUser->organisation;

                $apps = $applications::whereHas('group', function($query) use ($authUserOrg) {

                    $orgGroups = $authUserOrg->groups->pluck('id')->toArray();
                    $query->whereIn('id', $orgGroups);

                });
            }
            else if ($authUser && $authUser->canRead('group', $this->resourceType)) {

                $authUserGroups = $authUser->groups->pluck('id')->toArray();

                $apps = $applications::whereHas('group', function($query) use ($authUserGroups) {

                    $query->where('id', $authUserGroups);

                });
            }
            else if ($authUser && $authUser->canRead('own', $this->resourceType)) {
                $apps = $authUser->applications;
            }

            $appIds = array_merge($appIds, $apps->pluck('id')->toArray());
            $query->whereIn('application_id', $appIds);
        }
    }

    /**
     * note:
     *
     * todo:
     * * Update and test application process of other FAM resources with these two hooks.
     * * 1) Remove process in JsonApiController
     * * 2) Add private $creatingWithApplication and private $updatingWithApplication variables to each of the FAM Resource adapters
     */
    protected function creating($record, ResourceObject $resource)
    {
        if (property_exists($this, 'creatingWithApplication')) {
            $this->checkApplicationRelationship($record, 'create');
        }
    }

    protected function updating($record, ResourceObject $resource)
    {
        if (property_exists($this, 'updatingWithApplication')) {
            $this->checkApplicationRelationship($record, 'update');
        }
    }

    protected function checkApplicationRelationship($record, $action, $relationship = 'application')
    {
        $application = $record->application;

        if (is_null($application)) {
            abort(400, "Cannot $action resource without an application.");
        }

        $application = Resources::getClass('applications')::find($application->id);

        if ( !$application->accessible($action) )
        {
            $id = $relationship == 'application' ? $application->id : $record->id;
            $type = Str::plural($relationship);

            abort(403, "Forbidden action. You do not have authorisation to relate to this record (type: $type, id: $id).");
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
