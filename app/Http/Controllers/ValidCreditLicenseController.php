<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Documents\ValidateCreditLicenceDataInSalesforce;
use App\Features\DocumentDataViaMyCRM;
use App\Models\Application\Application;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use App\MyCRM\MyCrm;
use Exception;
use Feature;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class ValidCreditLicenseController extends Controller
{
    public function __construct(protected MyCrm $mycrm) {}

    public function __invoke(
        Application $application,
        ValidateCreditLicenceDataInSalesforce $validateSf,
    ) {
        try {
            Feature::for($application->loan_writer)->active(DocumentDataViaMyCRM::class)
                ? $this->validateDataInMyCRM($application)
                : $this->validateDataInSalesforce($application, $validateSf);

            return response()->json(['message' => 'Valid credit license details'], Response::HTTP_OK);
        } catch (Throwable $e) {
            Log::info('Incomplete Broker Credit License', [
                'application' => $application->guid,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['message' => 'Credit license not configured.'], Response::HTTP_BAD_REQUEST);
        }
    }

    private function validateDataInSalesforce(Application $application, ValidateCreditLicenceDataInSalesforce $validator): void
    {
        $relationship = Relationship::forApplication($application);
        $partner = Partner::find($relationship->Partner__c);

        throw_if(
            is_null($relationship) || is_null($partner),
            new Exception('Relationship and partner objects must exist.')
        );

        throw_unless(
            $partner->isCreditRepresentitive() || $partner->isCreditLicensee(),
            new Exception('Partner must be a credit rep or a licensee.')
        );

        $validator($relationship, $partner);
    }

    private function validateDataInMyCRM(Application $application): void
    {
        $owner = $application->loan_writer;

        throw_if(
            is_null($owner?->mycrm_id),
            new RuntimeException("Unable to get credit license information without a `mycrm_id`, missing on user {$owner?->id}"),
        );

        // If Saloon doesn't throw, we know this is successful, and we have a valid credit license.
        $this->mycrm->onBehalfOfUser((int) $owner->mycrm_id)->brokers()->license((int) $owner->mycrm_id);
    }
}
