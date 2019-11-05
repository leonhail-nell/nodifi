<?php

namespace App\Http\Helpers\JsonApi;

use Illuminate\Database\Eloquent\Model;

class Delete
{
    public static function make(Model $model, $id)
    {
        $model = $model->where('id', $id);
        $item = $model->first();

        $model->delete();

        return $item;
    }
}
