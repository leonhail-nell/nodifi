<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;

class Fetch extends Controller
{

    public static function make(Model $model, $id = null)
    {
        $relationships = $model::getRelated();
        $result        = $model;

        if ($relationships) {
            $result = $result->with($relationships);
        }

        if ($id) {
            $result = $result->where('id', $id)->first();
        } else {
            $result = $result->get();
        }

        return $result;
    }
}
