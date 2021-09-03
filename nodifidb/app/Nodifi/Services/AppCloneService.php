<?php

namespace App\Nodifi\Services;

use App\Events\Application\Cloned;
use App\Nodifi\CalculationEngine;
use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Service;
use Exception;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AppCloneService extends Service
{
    protected $name = 'clone';

    protected $clone;
    private $success = true;

    const NON_CLONEABLE_RESOURCES = [
        'Application', 'User', 'Calculation', 'Group',
        'Kind', 'Validation'
    ];

    protected $clonedResources = [];

    public function runService()
    {
        $data = $this->data()['data'] ?? null;

        if ( is_null($data) ) {

            $this->responseStatus = 400;
            $this->responseData = [
                'message' => 'The member data is required.'
            ];

            return;
        }

        $appId = $data['source-application-id'] ?? null;

        if ( is_null($appId)) {

            $this->responseStatus = 400;
            $this->responseData = [
                'message' => 'The member data.source-application-id is required.'
            ];

            return;
        }

        $app = Resources::getClass('applications')::find($appId);

        if ( is_null($app)) {

            $this->responseStatus = 404;
            $this->responseData = [
                'message' => 'Application not found.',
                'data' => [
                    'source-application-id' => $appId,
                ]
            ];

            return;
        }

        if ( !$app->accessible('update') )
        {
            $this->responseStatus = 403;
            $this->responseData = [
                'message' => 'Forbidden Access.',
                'data' => [
                    'source-application-id' => $appId,
                ]
            ];

            return;
        }

        $this->app = $app;

        $this->clone();

        if ($this->success) {
            $this->responseData = [
                'message' => 'Application cloned successfully.',
                'data' => [
                    'source-application-id' => $appId,
                    'clone-application-id'  => $this->clone->id,
                ]
            ];

            event(new Cloned($this->app, $this->clone));
        }
    }

    private function clone() {

        $this->clone = $this->app->replicate();
        $this->clone->save();

        $relationships = $this->getRelationships($this->app);

        try {

            $this->cloneRelationships($this->app, $this->clone, $relationships);

            // CalculationEngine::calculateValuesInApplication($this->clone);

        } catch (Exception $e) {

            $this->success = false;

            $this->clone->delete();

            $this->responseStatus = 500;
            $this->responseData = [
                'message' => 'Relationship clone error. Cloned data deleted.',
                'data' => [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTrace(),
                ]
            ];
        }
    }

    private function cloneRelationships($parent, $clone, $relationships) {

        // debug
        // if ($clone instanceof \App\Models\Application\Person) dd($relationships);

        foreach($relationships as $relationship) {

            // debug
            // if ($clone instanceof \App\Models\Application\Person && $relationship == 'parentParts') dd('here');

            if ( collect($parent->$relationship)->isEmpty() || collect($clone->$relationship)->isNotEmpty() ) continue;

            $relResource         = $this->getRelatedResource($parent->$relationship);
            $relModelClass       = get_class($parent->$relationship()->getModel());
            $relModelInstance    = new $relModelClass;
            $relResRelationships = $this->getRelationships($relModelInstance);

            foreach($relResource as $resource) {

                $resourceClone = null;

                // if the relationship is a morphTo (e.g. part->child()) the resourceClone needs to be saved and associated
                if ( $parent->$relationship() instanceof \Illuminate\Database\Eloquent\Relations\MorphTo  ) {

                    $resourceClone = $resource->replicate($this->getExcludedFields($relModelInstance));

                    if ( array_key_exists('application_id', $resource->toArray()) ) {
                        $resourceClone->application_id = $this->clone->id;
                    }

                    $resourceClone->save();

                    $clone->$relationship()->associate($resourceClone)->save();

                    $this->cloneRelationships($resource, $resourceClone, $relResRelationships);
                }
                else if ( $this->isCloneable($relModelClass) ) {

                    $resourceClone = $resource->replicate($this->getExcludedFields($relModelInstance));

                    $resourceClone = $clone->$relationship()->create($resourceClone->toArray());

                    if ( method_exists($resourceClone, 'application') ) {

                        $resourceClone->application()->associate($this->clone);
                        $resourceClone->save();
                    }

                    $this->cloneRelationships($resource, $resourceClone, $relResRelationships);
                }
                else {

                    if (method_exists($clone->$relationship(), 'save')) {
                        $clone->$relationship()->save($resource);
                    }
                    else {
                        $clone->$relationship()->associate($resource);
                    }
                }

                $clone->save();
            }
        }
    }

    private function getRelationships($resource) {
        return array_keys($resource->getRelated());
    }

    private function getRelatedResource($related) {
        return $related instanceof \Illuminate\Database\Eloquent\Collection ? collect($related) : collect([$related]);
    }

    private function isCloneable($modelClass) {
        return !in_array(Str::afterLast($modelClass, '\\'), self::NON_CLONEABLE_RESOURCES);
    }

    private function getExcludedFields($model) {

        $fields = Schema::getColumnListing($model->getTable());

        $fields = array_filter($fields, function($field) {
            return str_contains($field, '_id');
        });

        return $fields;
    }
}