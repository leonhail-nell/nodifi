<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class JsonFieldService extends Model
{
    
    public static function boot()
    {
        parent::boot();
        self::updating(function ($resource) {
            $resourceTable = strtolower($resource->table);
            $originalRecord = $resource->original;

            if (!empty($resource->attributes) && !empty($originalRecord)) {
                $originalExternalData = json_decode($originalRecord['external_data'], true);
                $incomingExternalData  = json_decode($resource->attributes['external_data'], true);
                $newExternalData = array_replace_recursive($originalExternalData,  $incomingExternalData);
                $resource->attributes['external_data'] = json_encode($newExternalData, true);
            }
        });
    }
}
