<?php

namespace App\Http\Helpers\JsonApi;

use Illuminate\Support\Facades\Date;

class SchemaHelpers
{
    public static function configFields($resourceType, $resource)
    {
        $fields = Resources::getSchemaFields($resourceType);

        $fieldsValues = [];

        foreach ($fields as $name => $type) {
            $value = $resource->$name;
            $name = str_replace('_', '-', $name);

            $fieldsValues[$name] = self::getCustomFieldFormat($value, $type);
        }

        return $fieldsValues;
    }

    private static function getCustomFieldFormat($value, $type)
    {
        /*
         *
         * date formats
         * ------------
         * Without this dateFieldFormat function, the date formats listed below
         * will result in a format like this "2022-09-10T14:30:00.000000Z" in the json api responses
         *
         */

        switch ($type) {
            case 'date':
            case 'date:Y-m-d':
            case 'datetime':
            case 'timestamp':
            case 'datetime:Y-m-d': // I don't know how to fix this yet, from model $casts
                $value = $value ? self::dateFieldFormat($type, $value) : null;

                break;
        }

        return $value;
    }

    private static function dateFieldFormat($type, $value)
    {
        $format = in_array($type, ['date', 'date:Y-m-d', 'datetime:Y-m-d']) ? 'Y-m-d' : 'Y-m-d H:i:s';

        return Date::parse($value)->format($format);
    }
}
