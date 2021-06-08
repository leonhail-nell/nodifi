<?php

namespace App\Nodifi\Mapping\Salesforce;

use App\Http\Controllers\Api\Auth\AuthenticateController;

use App\Traits\Nodifi\APIRequest;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;

use Exception;

abstract class ApplicationData extends AuthenticateController
{
    
    public static $levin, $address_list,$resources,$application,$channel,$partition;
    
    private $include_resources = ['parts','loan','businesses','people','references','purchases','assets','liabilities','expenses','incomes','occupancies','addresses','calculation','box','leads'];
    
    use APIRequest;
    
    public function __construct($app_id)
    {
        parent::__construct();
        $this->apiRouteNOD = 'applications/'.$app_id.'?calculate&include='.implode(',',$this->include_resources);
        self::$resources = $this->data();
        self::$levin = time();  
    }

    // * get your application data through this function
    private function data() {
        
        $json = $this->get($this->apiRouteNOD, $this->access_token);

        /*
         *  TEMPORARY LOAD THE JSON FILE FROM THE STORAGE 
        */

        // $fullPath = base_path() . "\\" . "storage\app\dat\\tests\\ticknflick.json";
        // $json = json_decode(file_get_contents($fullPath), true);        
        self::$application = $json['data'];

        self::$channel = Helpers::getChannel();
        self::$partition = Helpers::getPartition(self::$channel);
        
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

        // dd($resources['leads']);

        return $resources;
    }

    

    public function map() {
        
        return $this->mapData();
        
    }

	abstract protected function mapData();
}