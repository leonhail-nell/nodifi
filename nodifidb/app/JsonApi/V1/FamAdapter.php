<?php

namespace App\JsonApi\V1;

use App\Events\Application\Updated as FamUpdated;
use App\Http\Helpers\AssisterSubmissionJsonHelpers;
use App\Http\Helpers\JsonApi\Filters\FamAuthFilter;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;
use Illuminate\Support\Str;

class FamAdapter extends BaseAdapter
{
    protected $hasAppThrough = null;

    protected function authFilter($query)
    {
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

        $this->updateJsonData($record, $resource);
        $this->checkApplicationRelationship($record, 'update');
    }

    protected function created($record)
    {
        $application = $this->getApplication($record);

        event(new FamUpdated($application));
    }

    protected function updated($record)
    {
        $application = $this->getApplication($record);

        event(new FamUpdated($application));
    }

    protected function getApplication($record)
    {
        $relationship = $this->hasAppThrough;

        return is_null($relationship) ? $record->application : $record->$relationship->application;
    }

    protected function checkApplicationRelationship($record, $action)
    {
        $application = $this->getApplication($record);

        if ($application && ! $application->accessible($action)) {
            $id = $this->hasAppThrough ? $record->id : $application->id;
            $type = Str::plural($this->hasAppThrough ?? 'application');

            abort(403, "Forbidden action. You do not have authorisation to relate to this record (type: $type, id: $id).");
        }
    }
 

    protected function updateJsonData($record, ResourceObject $resource)
    {
        $resourceType = strtolower($resource->type);
        $resourceToCheck = [
            'assister-submissions'
        ];

        if (!in_array($resourceType, $resourceToCheck)){
            return;
        }

        if ($resourceType ==  'assister-submissions' &&  !empty($record->external_data)) {
            $originalRecord = $record->getOriginal();
            $originalExternalData = json_decode($originalRecord['external_data'], true);
            $incomingExternalData  = $record->external_data;
            $newExternalData = array_merge($originalExternalData,  $incomingExternalData);
            $record->external_data =  $newExternalData;
        }

    }
}
