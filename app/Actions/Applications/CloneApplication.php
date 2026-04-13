<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Enums\Leads\Source;
use App\Events\Application\Cloned;
use App\Exceptions\Applications\CloneException;
use App\Models;
use App\Nodifi\CalculationEngine;
use App\Nodifi\Enum\Values\ApplicationType;
use App\User;
use Exception;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOneOrMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

final class CloneApplication
{
    private const CLONE_SPECIFIC_FIELDS = [
        'Loan' => [
            'loan_type',
            'finance_for_business_purposes',
        ],
    ];

    /** @var array<int, array{type: string, parent_id: int|null, clone: Models\Model}> */
    private array $clonesContainer = [];

    public function __invoke(
        Models\Application\Application $sourceApplication,
        User $user,
        ?Models\Application\Application $destinationApplication = null,
    ): Models\Application\Application {
        Gate::forUser($user)->authorize('update', $sourceApplication);

        Log::info('CloneApplication: starting clone', [
            'source-application-id' => $sourceApplication->id,
            'user-id' => $user->id,
        ]);

        /** @var Models\Application\Application $clone */
        $clone = DB::transaction(function () use ($sourceApplication, $destinationApplication) {
            $clone = $destinationApplication ?? Models\Application\Application::make();

            $clone->forceFill([
                'guid' => Str::orderedUuid()->toString(),
                'clone' => 1,
                'source_application_id' => $sourceApplication->id,
                'owner_user_id' => $clone->owner_user_id ?: $sourceApplication->owner?->id,
                'group_id' => $clone->group_id ?: $sourceApplication->group_id,
            ])->save();

            $clone->users()->attach($sourceApplication->owner_user_id);

            $clone->leads()->create([
                'source' => Source::ClonedDeal,
                'expanded' => 1,
            ]);

            $relationships = $this->getRelationships($sourceApplication);

            try {
                $this->cloneRelationships($sourceApplication, $clone, $relationships, $sourceApplication, $clone);

                $clone->refresh();

                CalculationEngine::calculateValuesInApplication($clone);
            } catch (Exception $e) {
                throw CloneException::relationshipCloneFailed($e);
            }

            return $clone;
        });

        Cloned::dispatch($sourceApplication, $clone, $user);

        Log::info('CloneApplication: clone complete', [
            'source-application-id' => $sourceApplication->id,
            'clone-application-id' => $clone->id,
        ]);

        /** @var Models\Application\Application $cloned */
        $cloned = $clone->fresh();

        return $cloned;
    }

    /**
     * @param  Collection<int, string>  $relationships
     */
    private function cloneRelationships(
        Models\Model $parent,
        Models\Model $clone,
        Collection $relationships,
        Models\Application\Application $sourceApplication,
        Models\Application\Application $rootClone,
    ): void {
        foreach ($relationships as $relationship) {
            if (collect($parent->$relationship)->isEmpty()) {
                continue;
            }

            if (collect($clone->$relationship)->isNotEmpty() && $relationship !== 'parts') {
                continue;
            }

            $relResource = $this->getRelatedResource($parent->$relationship);

            /** @var class-string<Model> $relModelClass */
            $relModelClass = $parent->$relationship()->getModel()::class;
            $relModelInstance = new $relModelClass();
            $relResRelationships = $relModelInstance instanceof Models\Model
                ? $this->getRelationships($relModelInstance)
                : collect();

            foreach ($relResource as $resource) {
                if (! $resource instanceof Models\Model) {
                    continue;
                }

                if (! $relModelInstance instanceof Models\Model) {
                    continue;
                }

                $resourceClone = $this->getClone($resource);

                if ($parent->$relationship() instanceof MorphTo) {
                    if ($resource instanceof Models\Application\Business && $relationship === 'parent') {
                        continue;
                    }

                    $resourceClone = $this->cloneProcess($resource, $relModelInstance, $clone, $relationship, $rootClone);

                    $this->cloneRelationships($resource, $resourceClone, $relResRelationships, $sourceApplication, $rootClone);
                } elseif (is_null($resourceClone) && $this->isCloneable($relModelClass) && $relationship !== 'people') {
                    if (($sourceApplication->applicationType() === ApplicationType::consumerIndividual()->value && $resource->getAttribute('type') === 'person') ||
                        ($resource instanceof Models\Application\Business && $relationship === 'businesses') ||
                        ($resource instanceof Models\Application\Person && $relationship === 'person')) {
                        continue;
                    }

                    $resourceClone = $this->cloneProcess($resource, $relModelInstance, $clone, $relationship, $rootClone);

                    $this->clonesContainer[] = [
                        'type' => $relModelClass,
                        'parent_id' => $resource->getKey(),
                        'clone' => $resourceClone,
                    ];

                    $this->cloneRelationships($resource, $resourceClone, $relResRelationships, $sourceApplication, $rootClone);
                } elseif ($resourceClone || $this->isRelatable($relModelClass)) {
                    $this->saveOrAssociate($clone, $relationship, $resourceClone ?? $resource);
                }

                $clone->save();
            }
        }
    }

    private function cloneProcess(
        Models\Model $resource,
        Models\Model $relModelInstance,
        Models\Model $clone,
        string $relationship,
        Models\Application\Application $rootClone,
    ): Models\Model {
        $resourceClone = $resource->replicate($this->getExcludedFields($relModelInstance));
        $resourceClone->save();

        if (method_exists($resourceClone, 'application')) {
            $resourceClone->application()->associate($rootClone)->save();
        }

        if ($resourceClone instanceof Models\Application\Person) {
            $resourceClone->forceFill([
                'individual_id' => $resource->getAttribute('individual_id'),
            ])->save();
        }

        if ($resourceClone instanceof Models\Application\Business) {
            $resourceClone->forceFill([
                'organisation_id' => $resource->getAttribute('organisation_id'),
            ])->save();
        }

        $this->saveOrAssociate($clone, $relationship, $resourceClone);

        return $resourceClone;
    }

    /**
     * @return Collection<int, string>
     */
    private function getRelationships(Models\Model $resource): Collection
    {
        return collect($resource->getRelated())
            ->except(['assisterSubmissions', 'lenderSubmissions', 'sub'])
            ->keys();
    }

    /**
     * @return Collection<array-key, mixed>
     */
    private function getRelatedResource(mixed $related): Collection
    {
        return $related instanceof EloquentCollection ? $related->toBase() : collect([$related]);
    }

    private function getClone(Models\Model $resource): ?Models\Model
    {
        $data = collect($this->clonesContainer)
            ->where('type', $resource::class)
            ->where('parent_id', $resource->getKey())
            ->first();

        return $data['clone'] ?? null;
    }

    private function isCloneable(string $modelClass): bool
    {
        return ! in_array($this->getClassName($modelClass), [
            'User', 'Group', 'Kind',
            'Calculation', 'Lead', 'Purchase',
            'Box', 'Bid', 'BidLender', 'Quote',
            'Sub', 'MappingResult', 'FileNote',
            'Validation', 'Flow', 'Step',
            'FlowStatus', 'StepStatus',
            'EventLog', 'Commitment', 'Term', 'TermGroup',
            'LenderSubmission', 'AssisterSubmission',
        ]);
    }

    private function isRelatable(string $modelClass): bool
    {
        return in_array($this->getClassName($modelClass), [
            'User',
            'Group',
            'Kind',
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function getExcludedFields(Models\Model $model): array
    {
        $fields = Schema::getColumnListing($model->getTable());

        $excluded = array_filter($fields, function ($field) {
            return substr($field, -3) === '_id';
        });

        $className = $this->getClassName($model::class);

        if ($includedFields = self::CLONE_SPECIFIC_FIELDS[$className] ?? null) {
            $excluded = array_merge($excluded, array_filter($fields, function ($field) use ($includedFields) {
                return ! in_array($field, $includedFields);
            }));
        }

        return $excluded;
    }

    private function saveOrAssociate(
        Models\Model $resource,
        string $relationship,
        Models\Model $record,
    ): void {
        /** @var object $relation */
        $relation = $resource->$relationship();

        if ($relation instanceof HasOneOrMany || $relation instanceof BelongsToMany) {
            $relation->save($record);
        } elseif ($relation instanceof BelongsTo) {
            $relation->associate($record)->save();
        }
    }

    private function getClassName(string $class): string
    {
        return class_basename($class);
    }
}
