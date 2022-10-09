<?php

namespace Tests\Fakes\Nodifi\Salesforce;

use App\Models\Application\Application;
use App\Nodifi\SalesforcePush;

class FakeSalesforceController extends SalesforcePush
{
    public static bool $success;

    public function __construct($success)
    {
        self::$success = $success;
    }

    public static function insertSalesforceObj(string $sf_object, array $lead_data, ?Application $application = null)
    {
        if (! self::$success) {
            return ['error' => "Failed to submit the {$sf_object} application."];
        }

        return "fake-sf-{$sf_object}-id";
    }

    public static function updateSalesforceObj(string $sf_object, array $lead_data, ?Application $application = null)
    {
        return "fake-sf-{$sf_object}-id";
    }

    public static function fetchLeadEnquiryNumber()
    {
        return 'fake-enquiry-number';
    }

    public static function fetchCaseApplicationNumber()
    {
        return 'fake-case-number';
    }

    public static function fetchOppNumber()
    {
        return 'fake-opp-number';
    }

    public static function fetchCase($data)
    {
    }

    public static function fetchLead($data)
    {
    }

    public static function fetchOpportunity($data)
    {
    }
}
