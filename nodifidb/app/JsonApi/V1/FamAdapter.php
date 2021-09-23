<?php

namespace App\JsonApi\V1;

use App\Events\Application\Updated as FamUpdated;
use App\Http\Helpers\JsonApi\Filters\FamAuthFilter;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;
use Illuminate\Support\Str;

class FamAdapter extends BaseAdapter
{
    protected $hasAppThrough = null;

    protected function authFilter($query) {

        $authFilter = new FamAuthFilter($this->resourceType, $query);
        $authFilter->setHasAppThrough($this->hasAppThrough);

        return $authFilter->run();
    }

    protected function creating($record, ResourceObject $resource)
    {
        $this->checkApplicationRelationship($record, 'create');
    }

    protected function updating($record, ResourceObject $resource)
    {
        $this->checkApplicationRelationship($record, 'update');
    }

    protected function created($record) {

        $application = $record->application;

        event(new FamUpdated($application, $application->updatedEvent()));
    }

    protected function updated($record) {

        $application = $record->application;

        event(new FamUpdated($application, $application->updatedEvent()));
    }

    protected function checkApplicationRelationship($record, $action)
    {
        $relationship = $this->hasAppThrough;
        $application = is_null($relationship) ? $record->application : $record->$relationship->application;

        if ( $application && !$application->accessible($action) )
        {
            $id = $relationship ? $record->id : $application->id;
            $type = Str::plural($relationship ?? 'application');

            abort(403, "Forbidden action. You do not have authorisation to relate to this record (type: $type, id: $id).");
        }
    }
}