<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JsonFieldModel extends Model
{
    public static function boot()
    {
        parent::boot();
        self::updating(function ($model) {

            $fieldChange = $model->noOverwriteJsonFields;
            $originalRecord = $model->original;

            if (!is_null($fieldChange) && is_array($fieldChange)) {
                foreach($fieldChange as $field) {
                    if (!empty($fieldChange) && !empty($originalRecord) && isset($originalRecord[$field])) {
                        $originalExternalData = json_decode($originalRecord[$field], true);
                        $incomingExternalData  = json_decode($model->attributes[$field], true);
                        $newExternalData = array_replace_recursive($originalExternalData,  $incomingExternalData);
                        $model->attributes[$field] = json_encode($newExternalData, true);
                    }
                }
            }

        });
    }
}
