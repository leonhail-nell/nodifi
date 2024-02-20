<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Documents\ValidateCreditLicenceDataInSalesforce;
use App\Models\Application\Application;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use Exception;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Throwable;

class ValidCreditLicenseController extends Controller
{
    public function __invoke(
        Application $application,
        ValidateCreditLicenceDataInSalesforce $validate,
    ) {
        try {
            $relationship = Relationship::firstWhere('Nodifi_Username__c', $application->owner?->username);
            $partner = Partner::find($relationship?->Partner__c);

            throw_if(
                is_null($relationship) || is_null($partner),
                new Exception('Relationship and partner objects must exist.')
            );

            throw_unless(
                $partner->isCreditRepresentitive() || $partner->isCreditLicensee(),
                new Exception('Partner must be a credit rep or a licensee.')
            );

            $validate($relationship, $partner);

            return response()->json(['message' => 'Valid credit license details'], Response::HTTP_OK);
        } catch (Throwable $e) {
            Log::error('Incomplete Broker Credit License', [
                'application' => $application->guid,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['message' => 'Credit license not configured.'], Response::HTTP_BAD_REQUEST);
        }
    }
}
