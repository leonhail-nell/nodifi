<?php
/**
 * Copyright 2020 Cloud Creativity Limited.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

namespace App\JsonApi\V1;

use CloudCreativity\LaravelJsonApi\Eloquent\HasMany as JsonApiHasMany;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations;
use Neomerx\JsonApi\Contracts\Encoder\Parameters\EncodingParametersInterface;

// We need to create our own HasMany class and override the update function
// For this ticket: https://positivegroup.atlassian.net/browse/FLEX1-2168 (Patch Strategy)
class HasMany extends JsonApiHasMany
{
    /**
     * @param  Model  $record
     * @param  array  $relationship
     * @param  EncodingParametersInterface  $parameters
     * @return void
     */
    public function update($record, array $relationship, EncodingParametersInterface $parameters)
    {
        $strategy = $this->meta($relationship, 'strategy');

        $related = $this->findRelated($record, $relationship);
        $relation = $this->getRelation($record, $this->key);

        if ($relation instanceof Relations\BelongsToMany) {
            switch ($strategy) {
                // "replaces" all resource relationships with the ones in request payload
                case 'replace':
                    // note: ticket requirement's "replace" behavior matches the "detach" behavior of Laravel
                    $relation->sync($related);
                    break;

                    // adds the resource relationships from the request payload to the current ones
                case 'attach':
                    $relation->syncWithoutDetaching($related);
                    break;

                    // removes resource relationships found in the request payload from the current ones
                case 'detach':
                    $this->detachBelongsToMany($relation, $related);
                    break;

                default: break;
            }

            return;
        } else {
            $this->sync($relation, $record->{$this->key}, $related, $strategy);
        }
    }

    private function meta(&$relationship, $property = null)
    {
        $meta = $relationship['meta'] ?? [];

        if ($meta) {
            unset($relationship['meta']);
        }

        return is_null($property) ? $meta : $this->$property($meta);
    }

    private function strategy($meta)
    {
        $strategy = 'attach'; // default

        if ($meta && $strategy = $meta['strategy']) {
            $strategy = strtolower($strategy);
        }

        return $strategy;
    }

    // HELPERS

    /**
     * @param  Relations\HasMany|Relations\MorphMany  $relation
     * @param  Collection  $existing
     * @param $updated
     */
    // NOTE: Overwrote the parent's sync function
    protected function sync($relation, Collection $existing, Collection $updated, $strategy = 'attach')
    {
        $add = $updated;

        if (in_array($strategy, ['attach', 'replace'])) {
            $add = collect($add)->reject(function ($model) use ($existing) {
                return $existing->contains($model);
            });
        }

        if (in_array($strategy, ['replace', 'detach'])) {
            $remove = $strategy == 'detach' ? $add : $existing->reject(function ($model) use ($updated) {
                return $updated->contains($model);
            });

            if ($remove->isNotEmpty()) {
                $this->detach($relation, $remove);
            }
        }

        if (in_array($strategy, ['attach', 'replace'])) {
            $relation->saveMany($add);
        }
    }

    /**
     * @param  Relations\HasMany|Relations\MorphMany  $relation
     * @param  Collection  $remove
     */
    // NOTE: Overwrote the parent's detach function
    protected function detach($relation, Collection $remove)
    {
        /** @var Model $model */
        foreach ($remove as $model) {
            $model->setAttribute($relation->getForeignKeyName(), null)->save();
        }
    }

    // adapted from Illuminate\Database\Eloquent\Relations\Concerns\InteractsWithPivotTable::detach()
    private function detachBelongsToMany($relation, $related, $touch = true)
    {
        // adapted from Illuminate\Database\Eloquent\Relations\Concerns\InteractsWithPivotTable::newPivotQuery
        $newPivotQuery = function () use ($relation) {
            // adapted from Illuminate\Database\Eloquent\Relations\Concerns\InteractsWithPivotTable::newPivotStatement
            $newPivotStatement = function () use ($relation) {
                $relatedTable = $relation->getTable();

                return $relation->getBaseQuery()->newQuery()->from($relatedTable);
            };

            $query = $newPivotStatement();

            $foreignPivotKey = $relation->getForeignPivotKeyName();
            $parent = $relation->getParent();
            $parentKey = $relation->getParentKeyName();

            return $query->where($foreignPivotKey, $parent->$parentKey);
        };

        $query = $newPivotQuery();

        // adapted from Illuminate\Database\Eloquent\Relations\Concerns\InteractsWithPivotTable::parseIds (collection)
        $relatedKey = $relation->getRelatedKeyName();
        $ids = $related->pluck($relatedKey)->all();

        $relatedPivotKey = $relation->getRelatedPivotKeyName();
        $query->whereIn($relatedPivotKey, (array) $ids);
        $query->delete();

        if ($touch) {
            $relation->touchIfTouching();
        }
    }
}
