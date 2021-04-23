<?php

namespace App\Nodifi\Mapping\Salesforce;

use App\Http\Controllers\Api\Proxies\Leads\ApiController;
use App\Http\Controllers\SalesforceDataController;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

use App\Http\Helpers\LeadRelatedDataHelpers as Helpers;
use App\Http\Helpers\DataHelpers;

use App\Traits\Leads\PurchaseList;
use App\Traits\Leads\LeadData;

class ApplicationToLeadData extends ApplicationData
{
    private $levin, $primary_applicant;

    use PurchaseList, LeadData;

    public function mapData()
    {
        $channel = Helpers::getChannel();
        $partition = Helpers::getPartition($channel);
        $levin = time();
        $data = $this->data();

        //initialize variables for all objects
        $primary_role = Helpers::getPrimaryRole($data['calculations'], $data['accounts']);
        $primary_person = Helpers::getLeadPrimaryPerson($data['calculations'], $data['people']);

        //occupancy of primary person
        list($current_address, $current_occupancy) = Helpers::getCurrentOccupancy($data['occupancies'], $data['addresses'], $primary_person['id']);
        
        $purchaseList = $this->getPurchaseList($data['purchases'],$levin);
        
        $leadDataJSON = $this->getLeadData($data['accounts'], $primary_person, $data['incomes'], $primary_role, $data['loans'], $data['calculations'], $data['boxes'], $current_address, $purchaseList, $data['addresses'], $data['occupancies'], $partition, $channel);
        
        return json_encode($leadDataJSON);

    }

}
