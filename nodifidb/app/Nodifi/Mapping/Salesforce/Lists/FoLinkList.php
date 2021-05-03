<?php

namespace App\Nodifi\Mapping\Salesforce\Lists;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use Str;

use App\Nodifi\Mapping\Salesforce\ApplicationData;

class FoLinkList
{
    private $levin, $foLinks, $ids;
    
    public function getList($foLinks)
    {
        $this->levin = ApplicationData::$levin;
        $this->foLinks = $foLinks;
        $this->ids = [];
        $ctr = 0;
        
        $fo_resources = ['assets','incomes','expenses','liabilities'];
        // dd($foLinks['incomes']);
        
        $foLinkList = [];
        $resSFObject = [];
        
        foreach ($fo_resources as $resource) {
            $resSFObject[] = $this->getResourceSFObjectMapping($resource);
        }
        
        // dd($resSFObject);
        
        foreach ($resSFObject as $fo) {
            if(!empty($fo)){
                foreach ($fo as $sf_object => $object_data) {
                    foreach ($object_data as $data) {
                        $foLinkList[$ctr] = $this->getFoLinkMapping($data, $sf_object);
                        $source_resource = str_replace('1','',$sf_object);
                        $foLinkList[$ctr][$source_resource] = $data['source_id'];
                        $ctr++;
                    }
                }
            }
            
        }
        
        
        // dd($foLinkList);
        
        return $foLinkList;
        
    }
    
    private function getFoLinkMapping($data, $fo_source)
    {   
        // return $data;
        
        return [
            "attributes" => [
                "type" => "FO_Link__c"
            ],
            "Income__c"        =>   (isset($data['incomes'])) ? implode('; ',$data['incomes']) : "",
            "Expense__c"       =>   (isset($data['expenses'])) ? implode('; ',$data['expenses']) : "",
            "Liability__c"     =>   (isset($data['liabilities'])) ? implode('; ',$data['liabilities']) : "",
            "Asset__c"         =>   (isset($data['assets'])) ? implode('; ',$data['assets']) : "",
            "FO_Source__c"     =>   str_replace("1__c",'',$fo_source),
            "h_Application__c" =>   "levin-".$this->levin."-Application__c-0"
        ];
    }
    
    
    
    private function getResourceSFObjectMapping($resource)
    {
        $result = [];
        $resources = isset($this->foLinks[$resource]) ? $this->foLinks[$resource] :  [];
        
        foreach($resources as $foId => $fo){
            $sf_object = $fo['attributes']['type'];
            $source_resource = ucfirst(str_replace('1__c','',$sf_object));
            $external_ids = [];
            if(!empty($fo['relationships'])){
                foreach ($fo['relationships'] as $resource => $data) {
                    
                    foreach ($data as $key => $value) {
                        
                        if( isset($this->foLinks[$value['type']][$value['id']]) ){
                            
                            if(!in_array($value['type']."-".$value['id'],$this->ids)){
                                $external_ids[$value['type']][] = ($this->foLinks[$value['type']][$value['id']][Str::singular(ucfirst($value['type'])).'_External_ID__c']) ?? $this->foLinks[$value['type']][$value['id']][Str::singular(ucfirst($value['type'])).'_External_Id__c'];
                            }
                            
                            array_push($this->ids,$value['type']."-".$value['id']);
                            array_push($this->ids,Str::plural(strtolower($source_resource))."-".$foId);
                            
                        }
                        
                            
                    }
                    
                    if(!empty($external_ids)){
                        $result[$sf_object][$foId] = $external_ids;
                        $result[$sf_object][$foId]['source_id'] = ($fo[$source_resource.'_External_ID__c']) ?? $fo[$source_resource.'_External_Id__c'];
                    } else {
                        if(!in_array(Str::plural(strtolower($source_resource))."-".$foId,$this->ids)){
                            $result[$sf_object][$foId] = $external_ids;
                            $result[$sf_object][$foId]['source_id'] = ($fo[$source_resource.'_External_ID__c']) ?? $fo[$source_resource.'_External_Id__c'];
                        }
                    }
                    
                }
            } else {
                if(!in_array(Str::plural(strtolower($source_resource))."-".$foId,$this->ids)){
                    $result[$sf_object][$foId] = $external_ids;
                    $result[$sf_object][$foId]['source_id'] = ($fo[$source_resource.'_External_ID__c']) ?? $fo[$source_resource.'_External_Id__c'];
                }
                
                array_push($this->ids,Str::plural(strtolower($source_resource))."-".$foId);
            }
            
        }
        
        return $result;
    }

}

?>