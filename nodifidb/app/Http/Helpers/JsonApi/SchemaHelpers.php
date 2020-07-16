<?php

namespace App\Http\Helpers\JsonApi;

use Carbon\Carbon;

class SchemaHelpers
{
    public static function configFields($config, $resource)
    {
        $fields = [];

        foreach ($config as $k => $v) {
            $fields[$k] = self::getCustomFieldFormat($resource->$k, $v['type']);
        }

        return $fields;
    }

    private static function getCustomFieldFormat($value, $type) {

        switch ($type) {
            case 'date':
            case 'datetime':
            case 'timestamp':
                $value = $value ? self::dateFieldFormat($value) : null;
                break;
            case 'json':
                $value = $value ? json_decode($value) : null;
            break;
        }

        return $value;
    }

    private static function dateFieldFormat($value)
    {
        return Carbon::parse($value)->format('Y-m-d H:i:s');
    }
}
