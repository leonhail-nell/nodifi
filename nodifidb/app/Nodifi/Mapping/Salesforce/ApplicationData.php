<?php

namespace App\Nodifi\Mapping\Salesforce;

use App\Http\Controllers\Api\Proxies\Leads\ApiController;

use Exception;

abstract class ApplicationData extends ApiController
{
    private $resource;
    
    private $include_resources = ['parts','loan','businesses','people','references','purchases','assets','liabilities','expenses','incomes','occupancies','addresses','calculation','box'];
    
    public function __construct(Request $request = null)
    {
        $this->apiRouteNOD = 'applications/177?calculate&include='.implode(',',$this->include_resources);
        $this->resources = $this->data();
        
        parent::__construct($request);
    }

    // * get your application data through this function
    private function data() {
        //$this->datAPICall();

        /*** TEMPORARY LOAD THE JSON FILE FROM STORAGE */

        // $fullPath = base_path() . "\\" . "storage\app\dat\\tests\consumer-individual.json";
        // $fullPath = base_path() . "\\" . "storage\app\dat\\tests\consumer-joint.json";
        $fullPath = base_path() . "\\" . "storage\app\dat\\tests\dump1-flow-5-2.json";
        // $fullPath = base_path() . "\\" . "storage\app\dat\\tests\application_117.json";

        $json = json_decode(file_get_contents($fullPath), true);

        $application_id = 177; //temporary
        $json = $json;

        
        foreach ($json['included'] as $key => $value) {

            switch($value['type']){
                
                case 'businesses':
                case 'people':
                    $resources['accounts'][] = $value;
                    if ($value['type'] == 'people') {
                        $resources['people'][] = $value;
                    }
                    break;
                case 'calculations':
                case 'loans':
                    $resources[$value['type']] = $value;
                    break;
                    
                default:
                    $resources[$value['type']][] = $value;
                    break;
                    
            }
            
        }
        
        return $resources;
    }

    // private function cannotRun() {

    //     $queryServiceValidation = !array_key_exists($this->name(), self::$queryParams);
    //     $routeServiceValidation = $this->name() != self::$routeName;

    //     return $this->isQueryService() ? $queryServiceValidation : $routeServiceValidation;
    // }

    public function map() {

        // if ( $this->cannotRun() ) return false;

        return $this->mapData();
    }

	abstract protected function mapData();
}