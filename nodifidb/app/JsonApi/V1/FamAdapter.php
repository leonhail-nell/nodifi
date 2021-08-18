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
        if ($authUser->canRead('all', $this->resourceType)) return;

        $appIds = [-1]; // default, no records
        $applications = Resources::getClass('applications');

        $hasBasePermission = Resources::hasBasePermissions('read', $this->resourceType);

         /**
         * note:
         * * If Base (role) has permission to access guest resources
         * * THEN Include guest apps
         */
        if (Resources::hasBasePermissions('read', $this->resourceType, 'guest') && $guids = getMiddlewareData('GuestAppValidation')) {
            $appIds = $applications::guestApps()->whereIn('guid', $guids)->pluck('id')->toArray();
        }

        if ( is_null($authUser) ) return $query->whereIn('application_id', $appIds);

        if ($authUser->canRead('own', $this->resourceType)) {

            $authApps = $authUser->applications->pluck('id')->toArray();
            $appIds = array_merge($authApps, $appIds);
        }

        if ($authUser->canRead('organisation', $this->resourceType)) {

            $authUserOrg = $authUser->organisation;
            $authUserGroups = $authUserOrg->groups->pluck('id')->toArray();
        }
        else if ($authUser->canRead('group', $this->resourceType)) {

            $authUserGroups = $authUser->groups->pluck('id')->toArray();
        }

        $accessibleApps = $applications::whereHas('group', function($query) use ($authUserGroups) {
            $query->whereIn('id', $authUserGroups);
        });

        $appIds = array_merge($appIds, $accessibleApps->pluck('id')->toArray());

        if ( is_null($this->appRelationship) ) { // * direct application relationship
            $query->whereIn('application_id', $appIds);
        }
        else { // * indirect application relationship
            $query->whereHas($this->appRelationship, function($query) use ($appIds) {
                $query->whereIn('application_id', $appIds);
            });
        }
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