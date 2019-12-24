<?php

namespace App\Http\Helpers\JsonApi;

use Doctrine\Common\Inflector\Inflector;

class Functions {

    public static function parseRelated($value)
    {
        $delimiter = '|';
        $data = explode($delimiter, $value);

        $model = $data[0];
        $relationship = array_key_exists(1, $data) ? $data[1] : $data[0];

        return array($model, $relationship);
    }

    public static function getModelInstance($modelType) {
        $model = config('models.tenants.' . Inflector::pluralize($modelType));

        return new $model;
    }
}