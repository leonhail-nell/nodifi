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


    public function getRelatedRelationshipId($array_search, $relationship)
    {

        $key = array_search($array_search, array_column($this->parts, 'id'));

        return $this->parts[$key]['relationships'][$relationship]['data']['id'];
    }
    
}
