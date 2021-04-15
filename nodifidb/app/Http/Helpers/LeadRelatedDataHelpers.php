<?php

namespace App\Http\Helpers;

use Carbon\Carbon;

class LeadRelatedDataHelpers
{
    public static function getKindName($resource, $kindId)
    {
        $kindsPath = base_path() . "\\" . "resources\\files\\lookup\\kinds.json";
        $kinds = json_decode(file_get_contents($kindsPath), true);
       
        array_walk($kinds, function($item, $key) use (&$name, &$kindId, &$resource){
            if($item['name'] == ucfirst($resource)){
                $name = self::getName($item['children'],$kindId);
            }
        });
        
        return $name;
    }
    
    private static function getName($array, $kindId, $kindName=null)
    {
        
        foreach ($array as $item) {
            if($item['id'] != $kindId){
                if(!empty($item['children'])){
                    $kindName = self::getName($item['children'],$kindId,$kindName);
                }
            } else {
                $kindName = $item['name'];
                break;
            }
        }
        
        return $kindName;
        
    }
    
    public static function getParentChildKind($resource, $kindId)
    {
        $kindsPath = base_path() . "\\" . "resources\\files\\lookup\\kinds.json";
        $kinds = json_decode(file_get_contents($kindsPath), true);
        
        array_walk($kinds, function($item, $key) use (&$kind, &$kindId, &$resource){
            if($item['name'] == ucfirst($resource)){
                $kind = self::getChildren($item['children'],$kindId);
            } 
        });
        
        $parent = ($kind['parent']) ?? $kind;
        $child = ($kind['child']) ?? "";
        
        return array($parent,$child);
    }
    
    private static function getChildren($array, $kindId, $kindName=array(),$parent=null)
    {
        
        foreach ($array as $item) {
            if($item['id'] != $kindId){
                if(!empty($item['children'])){
                    $kindName = self::getChildren($item['children'],$kindId,$kindName,$item['name']);
                }
            } else {
                if(empty($parent)){
                    $kindName = $item['name'];
                } else {
                    $kindName['parent'] = $parent;
                    $kindName['child'] = $item['name'];
                }
                
                break;
            }
        }
        
        return $kindName;
        
    }

    
    public static function getRecordTypeId($sf_object, $name, $subName=null)
    {
        $recordTypePath = base_path() . "\\" . "resources\\files\\lookup\\recordtype.json";
        $recordTypes = json_decode(file_get_contents($recordTypePath), true);
        
        switch ($sf_object){
            case 'Purchase__c':
                $recordType = self::getTransformRecordType($name, $subName);
                break;
            default:
                $recordType = $name;
                break;
        }
        
        array_walk_recursive($recordTypes, function($item, $key) use (&$recordTypeId,&$recordType){
            if($item === $recordType)
                $recordTypeId = $key;
        });
        
        return $recordTypeId;
    }
    
    private static function getTransformRecordType($name,$subName,$is_null=false)
    {
        $recordType = null;
        
        switch($name){
            
            case "Motor Vehicle":
            case "Agricultural Machinery":
            case "Yellow Goods":
                $recordType = $name;
                break;
                
            case "Heavy Vehicles":
                $recordType = "Vehicle - Heavy";
                break;
                
            case "Other Equipment":
                $recordType = "Other Serial Numbered Asset";
                break;
                
            case "Motorbike (Road Registered)":
            case "Trail Bike (Unregistered)":
            case "Motorhome":
            case "Other Leisure":
                $recordType   = "Vehicle - Leisure";
                break;
                
            case "Caravan":
            case "Camper Trailer":
                $recordType   = "Vehicle - Light Trailer";
                break;
                
            case "Boat (Trailered)":
            case "Boat (Moared)":
            case "Jetski":
                $recordType   = "Marine - Vessel";
                break;

            default:
                $recordType = (!$is_null) ? self::getTransformRecordType($subName,true) : "";
                break;   
        }
        
        return $recordType;
    }

    public static function getRelatedRelationshipId($array_search, $relationship, $resource)
    {

        $key = array_search($array_search, array_column($resource, 'id'));

        return $resource[$key]['relationships'][$relationship]['data']['id'];
    }

    public static function getRoleBelongsToFO($accounts, $resource)
    {

        //get the role ids
        $ids = [];
        array_walk_recursive($accounts, function ($item, $key) use (&$ids) {
            if ($key === 'id') {
                $ids[] = $item;
            }
        });

        foreach ($resource  as $key => $value) {

            if (in_array($value['id'], $ids, TRUE)) {
                $roles[] = $value['Role_External_Id__c'];
            }
        }

        // change the array to semicolon delimited
        $roles = implode('; ', $roles);

        return $roles;
    }

    public static function transformYesNo($value)
    {
        if ($value == "Yes") {
            return 'true';
        }else{
            return 'false';
        }

    }
    
}
