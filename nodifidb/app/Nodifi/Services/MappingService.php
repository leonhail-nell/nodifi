<?php

namespace App\Nodifi\Services;

use App\Nodifi\Service;
use App\Models\Application\Application;
use App\Models\Application\Mapping;
use App\Models\Application\MappingResult;

class MappingService extends Service
{
    protected $name = 'mapping';

    protected function runService() {

        if ($this->isQueryService()) {
            $this->runQueryService();
        }
        else {
            $this->runRouteService();
        }
    }

    private function runQueryService() {

        $application_id = $this->data();
        $paramValue = explode(",",$this->paramValue());
        $mapping_ids = str_replace(['[',']'],'',$paramValue);
        
        $this->map($application_id, $mapping_ids);
    }

    private function runRouteService() {

        $application_id = $this->data();
        $paramValue = explode(",",$this->paramValue());
        $mapping_ids = str_replace(['[',']'],'',$paramValue);
        
        $this->map($application_id, $mapping_ids);
    }
    
    public function runProcess(){
        
        list($application_id,$mapping_ids) = $this->data();
        $this->map($application_id, $mapping_ids);
        
    }

    private function map($application_id, $mapping_ids) {
        
       $application = Application::find($application_id);
       $mappings = Mapping::whereIn('id',$mapping_ids)->get();
       
       foreach ($mappings as $mapping) {
           
           list($className, $method) = explode("@",$mapping['method']);
           $mappingClass = new $className($application_id);
           $jsonData = $mappingClass->$method();
           
           $this->createOrUpdate($application,$mapping, $jsonData);
            
       }
    
    }
    
    private function createOrUpdate($application, $mapping, $result) {
        
        $mapping_result = $application->mappingResults()->where('mapping_id',$mapping->id)->first();
        
        if(empty($mapping_result)) {
            
            $mapping_result = new MappingResult(['output' => $result]);
            $mapping_result->application()->associate($application);
            $mapping_result->mapping()->associate($mapping);
            
        } else {
            $mapping_result->output = $result;
        }
        
        
        $mapping_result->save();
        
    }
}