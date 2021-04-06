<?php

namespace App\Http\Helpers\JsonApi;

use Carbon\Carbon;

class SchemaHelpers
{
    public static function configFields($resourceType, $resource)
    {
        $fields = Resources::getSchemaFields($resourceType);

        $fieldsValues = [];
        foreach($fields as $name => $type)
        {
            $value = $resource->$name;
            $name = str_replace('_', '-', $name);

            $fieldsValues[$name] = self::getCustomFieldFormat($value, $type);
        }

        /**
         * note:
         * * if request is being bypassed, do NOT return any attributes
         */
        $isBypass = config('auth.bypass');

        return $isBypass ? [] : $fieldsValues;
    }

    private static function getCustomFieldFormat($value, $type) {

        switch ($type) {
            case 'date':
            case 'datetime':
            case 'timestamp':
            case 'datetime:Y-m-d': // I don't know how to fix this yet, from model $casts
                $value = $value ? self::dateFieldFormat($type, $value) : null;
                break;
            // case 'object':
            //     $value = $value ? json_decode($value) : null;
            // break;
        }

        return $value;
    }

    private static function dateFieldFormat($type, $value)
    {
        $format = in_array($type, ['date', 'datetime:Y-m-d']) ? 'Y-m-d' : 'Y-m-d H:i:s';
        return Carbon::parse($value)->format($format);
    }
}
