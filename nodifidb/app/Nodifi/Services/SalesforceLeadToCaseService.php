<?php
namespace App\Nodifi\Services;

use App\Nodifi\Service;
use App\Jobs\Salesforce\ScenarioCompleted;

class SalesforceLeadToCaseService extends Service
{
    public static $lead;

    protected $name = 'salesforce-push-lead-to-case';
    protected $allowedActions = ['update'];

    protected function runService()
    {
        $data = $this->data();

        if ($this->isQueryService()) {
            self::$lead = $data;
        }

        dispatch(new ScenarioCompleted(self::$lead));
    }

}

?>