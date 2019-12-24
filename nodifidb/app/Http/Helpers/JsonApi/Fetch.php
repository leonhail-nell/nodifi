<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;

use App\Http\Helpers\JsonApi\Functions as Helpers;

class Fetch extends Controller
{
    public static function make(Model $model, $id = null)
    {
        $relationships = $model::getRelated();
        $result = $model;

        if($relationships) {
            self::parseRelationship($relationships);
            $result = $result->with($relationships);
        }

        if($id) {
            $result = $result->where('id', $id)->first();
        } else {
            $result = $result->get();
        }

        return $result;
    }

    private static function parseRelationship(&$relationships) {
        foreach ($relationships as $idx => $rel) {
            list($model, $relationship) = Helpers::parseRelated($rel);

            $relationships[$idx] = $relationship;
        }
    }
}
