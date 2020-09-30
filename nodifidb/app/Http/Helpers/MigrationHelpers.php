<?php

namespace App\Http\Helpers;

use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;

class MigrationHelpers
{
    /**
     * @param type STRING can be 'migrate' or 'rollback'
     * @param ogCols ARRAY
     * @param newCols ARRAY
     * @param recordTYpe STRING 'resource'
     */
    public static function updateColumninFields($type, $ogCols, $newCols, $recordType)
    {
        $fields = Resources::getClass('fields');

        /**
         * This checks if there is already data in fields i.e. FieldsValidationSeeder has been run
         * This also prevents issues with fresh setup
         */
        if($fields::all()->isEmpty()) return;

        $count = count($ogCols);

        for($idx = 0; $idx < $count; $idx++)
        {
            $fieldName = ($type == 'migrate') ? $ogCols[$idx] : $newCols[$idx];
            $newFieldName = ($type == 'migrate') ? $newCols[$idx] : $ogCols[$idx];

            $field = $fields::where('record_type', $recordType)
                ->where('name', $fieldName)
                ->first();

            $field->name = $newFieldName;
            $field->label = str_replace('_', ' ', ucwords($newFieldName, '_'));
            $field->save();
        }
    }
}