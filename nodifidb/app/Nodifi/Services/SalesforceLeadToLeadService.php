<?php
namespace App\Nodifi\Services;

use App\Nodifi\Service;
use App\Jobs\Salesforce\LeadCompleted;

class SalesforceLeadToLeadService extends Service
{

    public static $lead, $levin, $partition, $channel, $application;

    protected $name = 'salesforce-push-lead-to-lead';
    protected $allowedActions = ['update'];

    protected function runService()
    {
        $data = $this->data();

        if ($this->isQueryService()) {
            self::$lead = $data;
        }

        dispatch(new LeadCompleted(self::$lead));
    }

  

}

?>