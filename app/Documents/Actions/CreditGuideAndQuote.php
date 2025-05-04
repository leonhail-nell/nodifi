<?php

declare(strict_types=1);

namespace App\Documents\Actions;

use App\Documents;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Features\DocumentDataViaMyCRM;
use App\Models\Application\Person;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use App\MyCRM\MyCrm;
use Feature;
use RuntimeException;

class CreditGuideAndQuote
{
    public function __construct(protected MyCrm $mycrm) {}

    public function __invoke(Person $person): Documents\CreditGuideAndQuote
    {
        throw_if(
            is_null($person->application?->loan_writer),
            new RuntimeException("Application {$person->application?->guid} has loan writer.")
        );

        return Feature::for($person->application->loan_writer)->active(DocumentDataViaMyCRM::class)
            ? $this->createWithDataFromMyCRM($person)
            : $this->createWithDataFromSalesforce($person);
    }

    protected function createWithDataFromSalesforce(Person $person): Documents\CreditGuideAndQuote
    {
        $relationship = Relationship::forApplication($person->application);

        throw_if(
            is_null($relationship),
            DocumentGenerationFailed::noAccount($person->application)
        );

        $partner = Partner::find($relationship->Partner__c);

        throw_if(
            is_null($partner),
            DocumentGenerationFailed::noPartner($person->application)
        );

        return new Documents\SalesforceCreditGuideAndQuote(
            application: $person->application,
            applicant: $person,
            user: $relationship,
            partner: $partner,
        );
    }

    protected function createWithDataFromMyCRM(Person $person): Documents\CreditGuideAndQuote
    {
        throw_if(
            is_null($person->application),
            DocumentGenerationFailed::noApplication()
        );

        throw_if(
            is_null($person->application->loan_writer),
            DocumentGenerationFailed::noLicensee($person->application)
        );

        throw_if(
            is_null($person->application->loan_writer->defaultGroup),
            DocumentGenerationFailed::noPartner($person->application)
        );

        $userId = (int) $person->application->loan_writer->mycrm_id;

        $connector = $this->mycrm->onBehalfOfUser($userId);

        $creditLicense = $connector->brokers()->license($userId);
        $topLenders = $connector->brokers()->topLenders($userId);

        return new Documents\MyCRMCreditGuideAndQuote(
            applicantName: (string) $person->name(),
            creditRep: $person->application->loan_writer->defaultGroup,
            loanWriter: $person->application->loan_writer,
            creditLicense: $creditLicense,
            topLenders: $topLenders,
        );
    }
}
