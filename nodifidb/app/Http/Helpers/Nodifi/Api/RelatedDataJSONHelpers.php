<?php

namespace App\Http\Helpers\Nodifi\Api;

use Carbon\Carbon;

use App\Http\Helpers\DataHelpers;

class RelatedDataJSONHelpers
{
    public static function getKindName($kinds, $resource, $kindId)
    {
        
        array_walk($kinds, function($item, $key) use (&$dataKeys, &$kindId, &$resource){
            if($item['name'] == ucfirst($resource)){
                $dataKeys = self::getChildren($item['children'],$kindId);
            }
        });
        
        return $dataKeys;
        
    }
    
    private static function getChildren($array, $kindId, $kindName=null){
        
        foreach ($array as $item) {
            if($item['id'] != $kindId){
                if(!empty($item['children'])){
                    $kindName = self::getChildren($item['children'],$kindId,$kindName);
                }
            } else {
                $kindName = $item['name'];
                break;
            }
        }
        
        return $kindName;
        
    }
    
}
