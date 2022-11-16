<?php

namespace App\Nodifi\Services;

use App\Jobs\Salesforce\LeadCompleted;
use App\Nodifi\Service;

class SalesforceLeadToLeadService extends Service
{
    public static $lead;

    public static $levin;

    public static $partition;

    public static $channel;

    public static $application;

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
