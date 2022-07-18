<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JsonField extends Model
{
    public static function boot()
    {
        parent::boot();
        self::updating(function ($model) {

            $fieldChange = $model->getDirty();
            $originalRecord = $model->original;

            //Get the updated fields
            foreach($fieldChange as $key => $value) {
                //Check if the value is an array
                if (is_object(json_decode($value))) { 
                    if (!empty($fieldChange) && !empty($originalRecord)) {
                        $originalExternalData = json_decode($originalRecord[$key], true);
                        $incomingExternalData  = json_decode($model->attributes[$key], true);
                        $newExternalData = array_replace_recursive($originalExternalData,  $incomingExternalData);
                        $model->attributes[$key] = json_encode($newExternalData, true);
                    }
                }
            }

        });
    }
}
