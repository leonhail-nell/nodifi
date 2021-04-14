<?php

namespace App\Http\Helpers;

use Carbon\Carbon;

class LeadRelatedDataHelpers
{
    public static function getKindName($resource, $kindId)
    {
        $kindsPath = base_path() . "\\" . "storage\app\dat\\tests\kinds-nested-json-array.json";
        $kinds = json_decode(file_get_contents($kindsPath), true);
        
        array_walk($kinds, function($item, $key) use (&$kindName, &$kindId, &$resource){
            if($item['name'] == ucfirst($resource)){
                $kindName = self::getChildren($item['children'],$kindId);
            } 
        });
        
        return $kindName;
        
    }
    
    private static function getChildren($array, $kindId, $kindName=array(),$parent=null){
        
        foreach ($array as $item) {
            if($item['id'] != $kindId){
                if(!empty($item['children'])){
                    $kindName = self::getChildren($item['children'],$kindId,$kindName,$item['name']);
                }
            } else {
                if(empty($parent)){
                    $kindName['parent'] = $item['name'];
                } else {
                    $kindName['parent'] = $parent;
                    $kindName['child'] = $item['name'];
                }
                
                break;
            }
        }
        
        return $kindName;
        
    }
    
}
