<?php

namespace Tests\Fakes\Nodifi\Salesforce;

use App\Jobs\Salesforce\FlowCompleted;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

class FakeSalesforceController extends FlowCompleted
{

    public static bool $success;

    public function __construct($success)
    {
        self::$success = $success;
    }
   
    public static function insertSalesforceObj(string $sf_object, array $lead_data, ?Application $application = null)
    {
        $flowCompleted = App::make(FlowCompleted::class, [
            'application' => $application,
            'flow' => $application->flowStatuses[0]->flow,
        ]);

        if (! self::$success) {

            $flowCompleted->failed();
        }

        $flowCompleted->success('fake-sf-id');

        return 'fake-sf-id';
    }

    public static function updateSalesforceObj(string $sf_object, array $lead_data, ?Application $application = null)
    {
        return 'fake-sf-id';
    }

    public static function fetchLeadEnquiryNumber()
    {
        return 'fake-enquiry-number';
    }

    public static function fetchLead($data){}
}
