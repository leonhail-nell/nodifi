<?php

namespace App\Nodifi\Mapping\Salesforce;

use App\Http\Controllers\Api\Proxies\Leads\ApiController;
use App\Http\Controllers\SalesforceDataController;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Http\Helpers\DataHelpers;

use App\Nodifi\Mapping\Salesforce\Lists\LeadDataList;

class ApplicationToLeadData extends ApplicationData
{
    private $levin, $primary_applicant;
    
    public function __construct($app_id)
    {
        parent::__construct($app_id);
    }

    public function mapData()
    {
        
        $leadData = new LeadDataList();
        $leadDataJSON = $leadData->getList($this->resources);
        
        return json_encode($leadDataJSON);

    }

}
