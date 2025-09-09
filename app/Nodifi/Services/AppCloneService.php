<?php

namespace App\Nodifi\Services;

use App\Events\Application\Cloned;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\CalculationEngine;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Service;
use Exception;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AppCloneService extends Service
{
    const CLONE_SPECIFIC_FIELDS = [
        'Loan' => [
            'loan_type',
            'finance_for_business_purposes',
        ],
    ];

    const RELATABLE_RESOURCES = [
        'User', 'Group', 'Kind',
    ];

    const UNCLONABLE_RESOURCES = [
        'User', 'Group', 'Kind',
        'Calculation', 'Lead', 'Purchase',
        'Box', 'Bid', 'BidLender', 'Quote',
        'Sub', 'MappingResult', 'FileNote',
        'Validation', 'Flow', 'Step',
        'FlowStatus', 'StepStatus',
        'EventLog', 'Commitment', 'Term', 'TermGroup',
        'LenderSubmission', 'AssisterSubmission',
    ];

    protected $name = 'clone';

    protected $clone;

    protected $clonedResources = [];

    private $success = true;

    private $clonesContainer = [];

    private ?Application $app;

    public function runService()
    {
        $data = $this->data()['data'] ?? null;

        $this->validateRequest($data);

        if ($this->responseStatus != 200) {
            return;
        }

        $this->app = Application::find($data['source-application-id']);

        $this->validateApp();

        if ($this->responseStatus != 200) {
            return;
        }

        $this->cloneInto(Application::find(data_get($data, 'destination-application-id')) ?? Application::make());

        if ($this->success) {
            $this->responseData = [
                'message' => 'Application cloned successfully.',
                'data' => [
                    'source-application-id' => $this->app?->id,
                    'clone-application-id' => $this->clone?->id,
                ],
            ];

            event(new Cloned($this->app, $this->clone));
        }
    }

    private function validateRequest($data)
    {
        if (is_null($data)) {
            $this->responseStatus = 400;
            $this->responseData = [
                'message' => 'The member data is required.',
            ];
        } elseif (! array_key_exists('source-application-id', $data)) {
            $this->responseStatus = 400;
            $this->responseData = [
                'message' => 'The member data.source-application-id is required.',
            ];
        }
    }

    private function validateApp()
    {
        $app = $this->app;

        if (is_null($app)) {
            $this->responseStatus = 404;
            $this->responseData = [
                'message' => 'Source application not found.',
            ];
        } elseif (! $app->accessible('update')) {
            $this->responseStatus = 403;
            $this->responseData = [
                'message' => 'Forbidden Access.',
            ];
        }
    }

    private function cloneInto(Application $application)
    {
        $this->clone = $application;

        $this->clone->forceFill([
            'guid' => Str::orderedUuid()->toString(),
            'clone' => 1,
            'source_application_id' => $this->app?->id,
            'owner_user_id' => $this->clone->owner_user_id ?: $this->app->owner?->id,
            'group_id' => $this->clone->group_id ?: $this->app->group_id,
        ])->save();

        $this->clone->users()->attach($this->app->owner_user_id);

        $relationships = $this->getRelationships($this->app);

        try {
            $this->cloneRelationships($this->app, $this->clone, $relationships);

            $this->clone->refresh();

            $this->createNewRelated();
        } catch (Exception $e) {
            $this->success = false;

            $this->clone->delete();

            $this->responseStatus = 500;
            $this->responseData = [
                'message' => 'Relationship clone error. Cloned data deleted.',
                'data' => [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTrace(),
                ],
            ];
        }
    }

    private function cloneRelationships($parent, $clone, $relationships, $source = '')
    {
        // debug
        // if ($clone instanceof \App\Models\Application\Application) {
        //     $this->clone->delete(); dd($relationships);
        // }

        foreach ($relationships as $relationship) {
            // debug
            // if ($clone instanceof \App\Models\Application\Asset && $relationship == 'address') {
            //     dd([get_class($parent), get_class($clone), $source, collect($clone->$relationship)->isNotEmpty()]);
            // }

            if (collect($parent->$relationship)->isEmpty()) {
                continue;
            }

            if (collect($clone->$relationship)->isNotEmpty() && $relationship !== 'parts') {
                continue;
            }

            $relResource = $this->getRelatedResource($parent->$relationship);
            $relModelClass = get_class($parent->$relationship()->getModel());
            $relModelInstance = new $relModelClass();
            $relResRelationships = $this->getRelationships($relModelInstance);

            foreach ($relResource as $resource) {
                $resourceClone = $this->getClone($resource);

                if ($parent->$relationship() instanceof MorphTo) {
                    if ($resource instanceof Business && $relationship === 'parent') {
                        continue;
                    }

                    $resourceClone = $this->cloneProcess($resource, $relModelInstance, $clone, $relationship);

                    $this->cloneRelationships($resource, $resourceClone, $relResRelationships);
                } elseif (is_null($resourceClone) && $this->isCloneable($relModelClass) && $relationship != 'people') {
                    if (($this->app->applicationType() === ApplicationType::consumerIndividual()->value && $resource->type === 'person') ||
                        ($resource instanceof Business && $relationship === 'businesses') ||
                        ($resource instanceof Person && $relationship === 'person')) {
                        continue;
                    }

                    $resourceClone = $this->cloneProcess($resource, $relModelInstance, $clone, $relationship);

                    $this->clonesContainer[] = [
                        'type' => $relModelClass,
                        'parent_id' => $resource?->id,
                        'clone' => $resourceClone,
                    ];

                    $this->cloneRelationships($resource, $resourceClone, $relResRelationships, get_class($parent));
                } elseif ($resourceClone || $this->isRelatable($relModelClass)) {
                    $this->saveOrAssociate($clone, $relationship, $resourceClone ?? $resource);
                }

                $clone->save();
            }
        }
    }

    private function cloneProcess($resource, $relModelInstance, $clone, $relationship)
    {
        $resourceClone = $resource->replicate($this->getExcludedFields($relModelInstance));
        $resourceClone->save();

        if (method_exists($resourceClone, 'application')) {
            $resourceClone->application()->associate($this->clone)->save();
        }

        $this->saveOrAssociate($clone, $relationship, $resourceClone);

        return $resourceClone;
    }

    private function createNewRelated()
    {
        CalculationEngine::calculateValuesInApplication($this->clone);
    }

    private function getRelationships($resource)
    {
        return collect($resource->getRelated())
            ->except(['assisterSubmissions', 'lenderSubmissions', 'sub'])
            ->keys();
    }

    private function getRelatedResource($related)
    {
        return $related instanceof \Illuminate\Database\Eloquent\Collection ? collect($related) : collect([$related]);
    }

    private function getClone($resource)
    {
        $data = collect($this->clonesContainer)
            ->where('type', get_class($resource))
            ->where('parent_id', $resource?->id)
            ->first();

        return $data['clone'] ?? null;
    }

    private function isCloneable($modelClass)
    {
        return ! in_array($this->getClassName($modelClass), self::UNCLONABLE_RESOURCES);
    }

    private function isRelatable($modelClass)
    {
        return in_array($this->getClassName($modelClass), self::RELATABLE_RESOURCES);
    }

    private function getExcludedFields($model)
    {
        $fields = Schema::getColumnListing($model->getTable());

        $excluded = array_filter($fields, function ($field) {
            return substr($field, -3) == '_id';
        });

        $className = $this->getClassName(get_class($model));

        if ($includedFields = self::CLONE_SPECIFIC_FIELDS[$className] ?? null) {
            $excluded = array_merge($excluded, array_filter($fields, function ($field) use ($includedFields) {
                return ! in_array($field, $includedFields);
            }));
        }

        return $excluded;
    }

    private function saveOrAssociate($resource, $relationship, $record)
    {
        if (method_exists($resource->$relationship(), 'save')) {
            $resource->$relationship()->save($record);
        } else {
            $resource->$relationship()->associate($record)->save();
        }
    }

    private function getClassName($modelClass)
    {
        return Str::afterLast($modelClass, '\\');
    }
}
