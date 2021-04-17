<?php

namespace App\Traits\Leads;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;

trait FoLinkList
{
    private $levin;
    
    private function getFoLinkList($included, $levin)
    {
        $this->levin = $levin;
        
        $fo_resource = ['assets','incomes','expenses','liabilities'];
        
        
        array_walk($included, function($parentItem, $parentKey) use (&$result, &$fo_resource){
            if(in_array($parentItem['type'],$fo_resource)){
                
                array_walk($parentItem['relationships'], function($item, $key) use (&$result2, &$fo_resource){
                    if(in_array($key,$fo_resource) && !empty($item['data'])){
                        $result2[$key] = $item['data']; 
                    }
                });
                $result[$parentItem['type']] = $result2;
    
            }
        });  
        
        // dd($result);
        
        
        // if(is_array($results)){
        //     return array_map(function($result) {
            
        //         $attributes    = $reference['attributes'];
        //         $relationships = $reference['relationships'];
        //         $kind          = $relationships['kind']['data']['id'];
        //         $address_id    = ($relationships['address']['data']['id']) ?? null;
                
        //         return $this->getFoLinkMapping($attributes,$kind, $address_id);
            
        //     }, $results);
        // }
        
        
    }
   

    private function getFoLinkMapping($attributes, $kind, $address_id)
    {   
        
        return [
            "Income__c"        => "levin-1606790157-Income1__c-0",
            "Expense__c"       => "",
            "Liability__c"     => "",
            "Asset__c"         => "",
            "FO_Source__c"     => "Income",
            "h_Application__c" => "levin-".$this->levind."-Application__c-0"
        ];
    }
    
    // private function getResourceSFObjectMapping($resources)
    // {
    //     return array_map(function($resource) {
            
            
    //         return $resource;
        
    //     }, $resources);
    // }

}

?>