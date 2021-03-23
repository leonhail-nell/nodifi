<?php

namespace App\Http\Helpers\Nodifi;

use App\Helpers\Nodifi\Api\Wrapper;

class ExpandLeadToFullAppHelpers
{
    /**
     * Expands the lead to a corresponding full app type
     *
     * @param string $app_type can be in the list of the applcation types in the apidocs
     * @param integer $lead_id
     * @return void
     */
    public static function expandTo($app_type, $lead_id)
    {
        $api = new Wrapper();   
        $api->createAppFromLead($app_type, $lead_id);
    }
}