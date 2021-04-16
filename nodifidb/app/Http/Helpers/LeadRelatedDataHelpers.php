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
    
    public static function getParentChildKind($resource, $kindId, $isMostParent=false)
    {
        $kindsPath = base_path() . "\\" . "resources\\files\\lookup\\kinds.json";
        $kinds = json_decode(file_get_contents($kindsPath), true);
        
        array_walk($kinds, function($item, $key) use (&$kind, &$kindId, &$resource, &$mostParentsList, &$isMostParent){
            if($item['name'] == ucfirst($resource)){
                $kind = self::getChildren($item['children'],$kindId,$isMostParent);
                $mostParentsList = array_column($item['children'],'name');
            } 
        });
        
        if($isMostParent){
            return array($mostParentsList, $kind);
        }
        
        $parent = ($kind['parent']) ?? $kind;
        $child = ($kind['child']) ?? "";
        
        return array($parent,$child);
    }
    
    private static function getChildren($children, $kindId, $isMostParent,$kindName = null,$parent=null,$kindWithNoChild=true,$parents=array())
    {
        
        foreach ($children as $item) {
            if($item['id'] != $kindId){
                if(!empty($item['children'])){
                    if($isMostParent)
                        array_push($parents,$item['name']);
                    $kindName = self::getChildren($item['children'],$kindId,$isMostParent,$kindName,$item['name'],false,$parents);
                }
            } else {
                if($kindWithNoChild){
                    $kindName = $item['name'];
                } else {
                    $kindName['parent'] = (empty($parents)) ? $parent : $parents;
                    $kindName['child'] = $item['name'];
                }
                
                break;
            }
        }
        
        return $kindName;
        
    }
    
    public static function getMostParentKindName($resource, $kindId)
    {
        list($mostParentsList, $kind) = self::getParentChildKind($resource, $kindId, true);
        
        if(isset($kind['parent'])){
            
            $parents = $kind['parent'];
            
            krsort($parents);
            $ctr = (count($parents) -1 );
            $loop = true;
            $mostParent = null;
            
            while($loop){
                if(in_array($parents[$ctr], $mostParentsList) ){
                    $mostParent = $parents[$ctr];
                    $loop = false;
                }
                
                $ctr--;
            }
        } else {
            $mostParent = $kind;
        }
        
        
        
        return $mostParent;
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
    
    
    public static function getPrimaryRole($roleList,$primaryApplicantId)
    {
        
        foreach ($roleList  as $role) {
            if ($role['id'] == $primaryApplicantId) {
                $primaryRole = $role['Role_External_Id__c'];
            }
        }
        
        return $primaryRole;
    }

    public static function getRelatedAddress($address_id, $address_list)
    {
        $key = array_search($address_id, array_column($address_list, 'id'));
        
        if ($key >= 0 && $key != false) {

            return $address_list[$key]['sf_address_id'];
        }
       
        return null;

    }
    
}
