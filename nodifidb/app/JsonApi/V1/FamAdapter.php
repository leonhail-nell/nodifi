<?php

namespace App\JsonApi\V1;

use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

// todo: APPLY to all FAM resource adapters
class FamAdapter extends BaseAdapter
{
    protected $appRelationship;

    protected function filter($query, Collection $filters)
    {
        // todo: uncomment when applied to other FAM resources and filterFamResource() has been removed from BaseAdapter->filter().
        // $this->filterFamResource($query);

        parent::filter($query, $filters);
    }

    /**
     * todo:
     *
     * * Once applied to other FAM resources
     * * Move filterFamResource from BaseAdapter to here
     */
    protected function filterFamResource($query)
    {
        $authUser = Auth::user();

        /**
         * note:
         * * if user can read all records of a resource, do not filter out
         */
        if ($authUser && $authUser->canRead('all', $this->resourceType)) return;

        $ids = [-1];

        $hasBasePermission = Resources::hasBasePermissions('read', $this->resourceType);

        /**
         * note:
         * * IF auth user can read guest resources
         * * OR Base (role) has permission to access guest resources
         * * THEN Include guest apps
         */
        if (($authUser && $authUser->canRead('guest', $this->resourceType)) || $hasBasePermission) {

            $guids = getMiddlewareData('GuestAppValidation');
            $ids = Resources::getClass('applications')::guestApps()->whereIn('guid', $guids)->pluck('id')->toArray();
        }

        // todo
        // if ($authUser && $authUser->canRead('organisation', $this->resourceType)) {}
        // if ($authUser && $authUser->canRead('group', $this->resourceType)) {}

        /**
         * note:
         * * If authenticated user can access own, also get own apps
         */
        if ($authUser && $authUser->canRead('own', $this->resourceType)) {
            $ids = array_merge($ids, $authUser->applications()->pluck('id')->toArray());
        }

        $query
        ->when(is_null($this->appRelationship), function($query) use ($ids) {
            $query->whereIn('application_id', $ids);
        })
        ->when($this->appRelationship, function($query) use ($ids) {
            $query->whereHas($this->appRelationship, function($query) use ($ids) {
                $query->whereIn('application_id', $ids);
            });
        });
    }

    /**
     * todo:
     *
     * * Once applied to other FAM resources
     * * Remove creating/updating and checkApplicationRelationship functions in BaseAdapter
     */
    protected function creating($record, ResourceObject $resource)
    {
        $this->checkApplicationRelationship($record, 'create');
    }

    protected function updating($record, ResourceObject $resource)
    {
        $this->checkApplicationRelationship($record, 'update');
    }

    // todo: remove $relationship when this function is removed from BaseAdapter
    protected function checkApplicationRelationship($record, $action, $relationship = null)
    {
        $relationship = $this->appRelationship;

        $application = is_null($relationship) ? $record->application : $record->$relationship->application;

        // * If the FAM resource is directly related to the application and doesn't have an app relationship
        if (is_null($relationship) && is_null($application)) {
            abort(400, "Cannot $action resource without an application.");
        }

        if ( $application && !$application->accessible($action) )
        {
            $id = $relationship ? $record->id : $application->id;
            $type = Str::plural($relationship ?? 'application');

            abort(403, "Forbidden action. You do not have authorisation to relate to this record (type: $type, id: $id).");
        }
    }
}