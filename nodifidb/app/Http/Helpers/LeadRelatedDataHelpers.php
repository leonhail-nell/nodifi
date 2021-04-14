<?php

namespace App\Http\Helpers;

use Carbon\Carbon;

class LeadRelatedDataHelpers
{
    public static function getKindName($resource, $kindId)
    {
        $kindsPath = base_path() . "\\" . "resources\\files\\lookup\\kinds.json";
        $kinds = json_decode(file_get_contents($kindsPath), true);
        
        array_walk($kinds, function($item, $key) use (&$kindName, &$kindId, &$resource){
            if($item['name'] == ucfirst($resource)){
                $kindName = self::getChildren($item['children'],$kindId);
            } 
        });
        
        return $kindName;
        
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
    
    public static function getRecordTypeMapping($assetType, $subAssetType)
    {
        $recordTypePath = base_path() . "\\" . "resources\\files\\lookup\\recordtype.json";
        $recordTypes = json_decode(file_get_contents($recordTypePath), true);
        
        $transformRecordType = self::getTransformRecordType($assetType, $subAssetType);
        
        array_walk_recursive($recordTypes, function($item, $key) use (&$recordType,&$transformRecordType){
            if($item === $transformRecordType)
                $recordType = $key;
        });
        
        return $recordType;
    }
    
    private static function getTransformRecordType($assetType,$subAssetType,$is_null=false)
    {
        $recordType = null;
        
        switch($assetType){
            
            case "Motor Vehicle":
            case "Agricultural Machinery":
            case "Yellow Goods":
                $recordType = $assetType;
                break;
                
            case "Heavy Vehicles":
                $recordType = "Vehicle Heavy";
                break;
                
            case "Other Equipment":
                $recordType = "Other Serial Numbered Asset";
                break;
                
            case "Motorbike (Road Registered)":
            case "Trail Bike (Unregistered)":
            case "Motorhome":
            case "Other Leisure":
                $recordType   = "Vehicle Leisure";
                break;
                
            case "Caravan":
            case "Camper Trailer":
                $recordType   = "Vehicle Light Trailer";
                break;
                
            case "Boat (Trailered)":
            case "Boat (Moared)":
            case "Jetski":
                $recordType   = "Marine Vessel";
                break;

            default:
                $recordType = (!$is_null) ? self::getTransformRecordType($subAssetType,true) : "";
                break;   
        }
        
        return $recordType;
    }
    
}
