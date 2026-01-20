<?php

declare(strict_types=1);

namespace App\Lodata;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Contracts\FamResource;
use App\Models\Application\FinancialLog;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Application\Lender;
use App\Models\Application\Note;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\User;
use Flat3\Lodata\Drivers\EloquentEntitySet as BaseEloquentEntitySet;
use Flat3\Lodata\Entity;
use Flat3\Lodata\Exception\Protocol\ForbiddenException;
use Flat3\Lodata\Helper\PropertyValue;
use Flat3\Lodata\Helper\PropertyValues;
use Generator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class EloquentEntitySet extends BaseEloquentEntitySet
{
    public function query(): Generator
    {
        $builder = $this->getBuilder();

        $properties = $this->getSelectedProperties();

        $key = $this->getType()->getKey();

        if ($key && ! $properties[$key]) {
            $properties[] = $key;
        }

        $builder->select('*');

        if ($this->navigationSource) {
            /** @var Entity $sourceEntity */
            $sourceEntity = $this->navigationSource->getParent();
            $expansionPropertyName = $sourceEntity->getEntitySet()->getPropertySourceName($this->navigationSource->getProperty());

            /** @var Model $source */
            $source = $sourceEntity->getSource();
            $expansionBuilder = $source->$expansionPropertyName();

            if ($source->relationLoaded($expansionPropertyName)) {
                foreach (Collection::wrap($source->getRelation($expansionPropertyName)) as $model) {
                    yield $this->modelToEntity($model);
                }

                return;
            }

            $builder = $expansionBuilder;

            if ($builder instanceof HasManyThrough) {
                $builder->select($builder->getRelated()->getTable().'.*');
            }
        }

        $this->configureBuilder($builder);

        $builder->with($this->getRelationships());

        $page = 1;
        $skipValue = $this->getSkip()->getValue();

        $chunkSize = self::$chunkSize;

        if ($this->getTop()->hasValue() && $this->getTop()->getValue() > 0) {
            $chunkSize = $this->getTop()->getValue();
        }

        while (true) {
            $offset = (($page++ - 1) * $chunkSize) + $skipValue;
            $results = $builder->offset($offset)->limit($chunkSize)->get();

            foreach ($results as $result) {
                yield $this->modelToEntity($result);
            }

            if ($results->count() <= $chunkSize) {
                break;
            }
        }
    }

    public function read(PropertyValue $key): Entity
    {
        Gate::authorize('view', $this->getModelByKey($key));

        return parent::read($key);
    }

    public function create(PropertyValues $propertyValues): Entity
    {
        $model = $this->getModel();

        if ($model instanceof LodataReadonly) {
            throw new ForbiddenException('forbidden', 'This object is read-only');
        }

        if (! $this->canCreate($model, $propertyValues)) {
            throw new ForbiddenException('forbidden', 'This action is unauthorized');
        }

        return parent::create($propertyValues);
    }

    public function update(PropertyValue $key, PropertyValues $propertyValues): Entity
    {
        if ($this->getModel() instanceof LodataReadonly) {
            throw new ForbiddenException('forbidden', 'This object is read-only');
        }

        Gate::authorize('update', $this->getModelByKey($key));

        return parent::update($key, $propertyValues);
    }

    public function delete(PropertyValue $key): void
    {
        if ($this->getModel() instanceof LodataReadonly) {
            throw new ForbiddenException('forbidden', 'This object is read-only');
        }

        Gate::authorize('delete', $this->getModelByKey($key));

        parent::delete($key);
    }

    public function getBuilder(): Builder
    {
        /** @var App\User */
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return parent::getBuilder();
        }

        return match ($this->getModel()::class) {
            User::class => $this->getModel()->newQuery(),
            Group::class => $this->getModel()->newQuery(),
            Application::class => $this->getModel()->newQuery()->whereHas('owner', fn ($q) => $q->active()->accessible($user)),
            Lead::class => $this->getModel()->newQuery()->whereHas('application.owner', fn ($q) => $q->accessible($user)),
            Business::class => $this->getModel()->newQuery()->whereHas('application.owner', fn ($q) => $q->accessible($user)),
            Lender::class => $this->getModel()->newQuery(),
            Person::class => $this->getModel()->newQuery()->whereHas('application.owner', fn ($q) => $q->accessible($user)),
            FinancialLog::class => $this->getModel()->newQuery()->whereHas('application.owner', fn ($q) => $q->accessible($user)),
            Part::class => $this->getModel()->newQuery()->whereHas('application.owner', fn ($q) => $q->accessible($user)),
            default => $this->getModel()->newQuery(),
        };
    }

    /**
     * Apply the provided property values to the provided model
     *
     * @param  Model  $model  Model instance
     * @param  PropertyValues  $propertyValues  Property values
     */
    protected function setModelAttributes(Model $model, PropertyValues $propertyValues): Model
    {
        foreach ($propertyValues->getDeclaredPropertyValues() as $propertyValue) {
            $propertyName = $this->getPropertySourceName($propertyValue->getProperty());

            if (property_exists($this->getModel(), 'writeable') && ! in_array($propertyName, $this->getModel()->writeable ?? [])) {
                continue;
            }

            $model->setAttribute(
                $propertyName,
                $propertyValue->getPrimitive()->toMixed()
            );
        }

        return $model;
    }

    protected function getApplicationFromFamResource(PropertyValues $propertyValues, FamResource&Model $model): Application
    {
        $key = $model->application()->getForeignKeyName();

        $value = $propertyValues->get($key)->getPrimitiveValue();

        return Application::findOrFail($value);
    }

    protected function canCreate(Model $model, PropertyValues $propertyValues): bool
    {
        return match (true) {
            $model instanceof FamResource => Gate::check('create', [
                $model::class,
                $this->getApplicationFromFamResource($propertyValues, $model),
            ]),
            $model instanceof Application => Gate::check('create', [
                $model::class,
                User::findOrFail($propertyValues->get('user_id')->getPrimitiveValue()),
                Group::findOrFail($propertyValues->get('group_id')->getPrimitiveValue()),
            ]),
            $model instanceof Note => Gate::check('create', [
                $model::class,
                Application::findOrFail($propertyValues->get('application_id')->getPrimitiveValue()),
            ]),
            default => Gate::check('create', $model),
        };
    }
}
