<?php
namespace App\Nodifi\Mapping\Salesforce;

use App\Nodifi\Mapping\Salesforce\ApplicationData;


class LeadToCaseData extends ApplicationData
{

    public function __construct($app_id)
    {
        parent::__construct($app_id);
    }

    protected function mapData()
    {
        dd(self::$resources, self::$application);

        //DO THE MAPPING HERE

    }



}
