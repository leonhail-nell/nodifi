<?php

namespace App\Nodifi\Mapping\Salesforce;

use App\Nodifi\Mapping\Salesforce\Lists\LeadDataList;

class ApplicationLeadData extends ApplicationData
{
    public function __construct($app_id)
    {
        parent::__construct($app_id);
    }

    public function mapData()
    {
        $leadData = new LeadDataList();
        $leadDataJSON = $leadData->getList();

        return json_encode($leadDataJSON);
    }
}
