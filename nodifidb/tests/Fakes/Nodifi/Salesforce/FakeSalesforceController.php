<?php

namespace Tests\Fakes\Nodifi\Salesforce;

use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class FakeSalesforceController
{

    public static bool $success;

    public function __construct($success)
    {
        self::$success = $success;
    }
   
    public static function insertSalesforceObj(string $sf_object, array $lead_data, ?Application $application = null)
    {
        Log::info('FakeSalesforceController Application ', [self::$success]);

        if (! self::$success) {

            return self::failed($application);

        }

        self::success('fake-sf-id', $application);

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

    public static function success(string $sfObjectId, $application)
    {
        $externalData = [
            'sf-lead' => $sfObjectId, 
            'sf-application-number' => self::fetchLeadEnquiryNumber($sfObjectId)
        ];

        $assisterSub = $application->assisterSubmissions()->active()->first();

        $assisterSub->update([
            'external_reference' => $sfObjectId, 
            'external_data' => $externalData
        ]);

        $application->update([
            'status' => ApplicationStatus::review()->value,
            'stage' => ApplicationStage::applicationReview()->value
        ]);
    }

    public static function failed($application): void
    {
        $application->assisterSubmissions()->active()->first()->update([
            'active' => 0
        ]);

        $application->update([
            'status' => ApplicationStatus::draft()->value,
            'stage' => ApplicationStage::submissionToTargetFailed()->value
        ]);

        throw new RuntimeException(
            "Failed to submit application"
        );
    }

    public static function fetchLead($data){}
}
