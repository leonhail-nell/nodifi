<?php

namespace App\Http\Helpers\Business;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Kind;
use App\Models\Application\Part;
use Illuminate\Support\Str;

class TemplateHelpers
{
    public static function attachLoan($app, $kindId, $attributes = [])
    {
        $loan = $app->loan()->where($attributes);

        return self::attachToOne($app, $loan, 'loans', $kindId, $attributes);
    }

    public static function attachBusiness($app, $kindId, $attributes = [])
    {
        $businesses = $app->businesses();
        $business = $businesses->where('kind_id', $kindId)->where($attributes);

        return self::attachToMany($app, $business, 'businesses', $kindId, $attributes);
    }

    public static function attachPerson($app, $kindId, $attributes = [])
    {
        $people = $app->people();
        $person = $people->where('kind_id', $kindId);

        return self::attachToMany($app, $person, 'people', $kindId, $attributes);
    }

    public static function attachToOne($app, $appResource, $appResourceType, $kindId, $attributes = [])
    {
        $kind = Resources::getClass('kinds')::find($kindId);

        if ($appResource->exists()) {
            $appResource = $appResource->first();
            $appResourceKind = $appResource->kind()->first();

            if ($appResourceKind->id != $kind->id) {
                $appResourceType = ucwords(Str::plural($appResourceType));
                abort(400, "Cannot build template. Incorrect {$appResourceType} [{$appResource->id}] - Kind ({$appResourceKind->name}).");
            } else {
                return $appResource;
            }
        } else {
            return self::attachApplicationResource($app, $appResourceType, $kind, $attributes);
        }
    }

    public static function attachToMany($app, $appResource, $appResourceType, $kindId, $attributes)
    {
        $kind = Resources::getClass('kinds')::find($kindId);

        if ($appResource->exists()) {
            return $appResource->first();
        } else {
            return self::attachApplicationResource($app, $appResourceType, $kind, $attributes);
        }
    }

    public static function attachApplicationResource($app, $appResourceType, $kind, $attributes)
    {
        $resource = Resources::getModel($appResourceType);

        $resource->kind()->associate($kind);

        $resource->application()->associate($app);

        if ($attributes) {
            foreach ($attributes as $field => $value) {
                $resource->$field = $value;
            }
        }

        $resource->save();

        return $resource;
    }

    public static function relateParts($app, $partKind, $parentPart, $childPart, $attributes = [], $partType = null)
    {
        $part = $app->parts()->where('kind_id', $partKind)->where($attributes);

        if ($part->doesntExist()) {
            $part = Part::make();

            if ($attributes) {
                foreach ($attributes as $field => $value) {
                    $part->$field = $value;
                }
            }

            $part->kind()->associate(Kind::find($partKind));

            $part->application()->associate($app);
            $part->parent()->associate($parentPart);
            $part->child()->associate($childPart);

            if (! blank($partType)) {
                $part->where(['priority' => null, 'child_partable_id' => $childPart->id, 'child_partable_type' => $partType])->orWhere('priority', 0)->delete();
            }

            $part->save();
        } else {
            $part = $part->first();

            if ($part->parent()->doesntExist()) {
                $part->parent()->associate($parentPart);
            }

            if ($part->child()->doesntExist()) {
                $part->child()->associate($childPart);
            }

            $part->save();
        }
    }
}
