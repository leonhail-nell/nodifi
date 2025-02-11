<?php

namespace App\Nodifi\Mapping\Salesforce;

use App\Http\Controllers\Api\Auth\AuthenticateController;
use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Models\Application\Application;
use App\Nodifi\CalculationEngine;
use App\Traits\Nodifi\APIRequest;

abstract class ApplicationData extends AuthenticateController
{
    use APIRequest;

    public static $levin;

    public static $address_list;

    public static $resources;

    public static $application;

    public static $channel;

    public static $partition;

    private $include_resources = ['parts', 'loan', 'businesses', 'people', 'references', 'purchases', 'assets', 'liabilities', 'expenses', 'incomes', 'occupancies', 'addresses', 'calculation', 'box', 'leads'];

    private string $apiRouteNOD;

    public function __construct($app_id)
    {
        parent::__construct();

        /** @var \App\Models\Application\Application */
        $application = Application::findOrFail($app_id);

        CalculationEngine::calculateValuesInApplication($application);

        $this->apiRouteNOD = 'applications/'.$app_id.'?include='.implode(',', $this->include_resources);
        self::$resources = $this->data();
        self::$levin = time();
    }

    abstract protected function mapData();

    public function map()
    {
        return $this->mapData();
    }

    // * get your application data through this function
    private function data()
    {
        $json = $this->get($this->apiRouteNOD, $this->access_token);

        /*
         *  TEMPORARY LOAD THE JSON FILE FROM THE STORAGE
         */

        // $fullPath = base_path() . "//" . "storage/app/dat//tests//full-app.json"; //---> dev ND
        // $json = json_decode(file_get_contents($fullPath), true);
        self::$application = $json['data'];

        self::$channel = Helpers::getChannel();
        self::$partition = Helpers::getPartition(self::$channel);

        foreach ($json['included'] as $key => $value) {
            switch ($value['type']) {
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

        return $resources ?? [];
    }
}
