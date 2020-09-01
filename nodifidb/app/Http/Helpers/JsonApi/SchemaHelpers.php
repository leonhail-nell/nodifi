<?php

namespace App\Http\Helpers\JsonApi;

use Carbon\Carbon;

class SchemaHelpers
{
    public static function configFields($config, $resource)
    {
        $fields = [];

        foreach ($config as $k => $v) {
            $fieldName = str_replace('-', '_', $k);
            $fieldValue = ($fieldName == "config") ? json_decode($resource->$fieldName) : $resource->$fieldName;
            $fields[$k] = self::getCustomFieldFormat($fieldValue, $v['type']);
        }

        return $fields;
    }

    private static function getCustomFieldFormat($value, $type) {

        switch ($type) {
            case 'date':
            case 'datetime':
            case 'timestamp':
                $value = $value ? self::dateFieldFormat($type, $value) : null;
                break;
            case 'json':
                $value = $value ? json_decode($value) : null;
            break;
        }

        return $value;
    }

    private static function dateFieldFormat($type, $value)
    {
        $format = ($type == 'date') ? 'Y-m-d' : 'Y-m-d H:i:s';
        return Carbon::parse($value)->format($format);
    }
}
