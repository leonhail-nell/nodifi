<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Actions\Documents\ValidateCreditLicenceDataInSalesforce;
use App\Enablement\Actions\ValidatePrivacyAndCreditGuide;
use App\Features\DocumentDataViaMyCRM;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use Exception;
use Laravel\Pennant\Feature;

final readonly class ValidatePrivacyAndCreditGuideController
{
    public function __invoke(
        Application $application,
        Person $person,
        ValidatePrivacyAndCreditGuide $validatePrivacyAndCreditGuide,
        ValidateCreditLicenceDataInSalesforce $validator,
    ) {
        if (! Feature::for($application->loan_writer)->active(DocumentDataViaMyCRM::class)) {
            $relationship = Relationship::forApplication($application);
            $partner = Partner::find($relationship?->Partner__c);

            throw_if(
                is_null($relationship) || is_null($partner),
                new Exception('Relationship and partner objects must exist.')
            );

            throw_unless(
                $partner->isCreditRepresentitive() || $partner->isCreditLicensee(),
                new Exception('Partner must be a credit rep or a licensee.')
            );

            $validator($relationship, $partner);

            return;
        }

        $validatePrivacyAndCreditGuide($application, $person);
    }
}
