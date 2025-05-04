<?php

declare(strict_types=1);

namespace App\Documents\Actions;

use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\PrivacyDisclosure;
use App\Features\DocumentDataViaMyCRM;
use App\Models\Application\Person;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use Feature;

class PrivacyForApplicant
{
    public function __invoke(Person $person): PrivacyDisclosure
    {
        return Feature::for($person->application?->loan_writer)->active(DocumentDataViaMyCRM::class)
            ? $this->createWithDataFromNodifi($person)
            : $this->createWithDataFromSalesforce($person);
    }

    protected function createWithDataFromSalesforce(Person $person): PrivacyDisclosure
    {
        $relationship = Relationship::forApplication($person->application);

        $partner = Partner::find($relationship?->Partner__c);
        throw_if(is_null($partner), DocumentGenerationFailed::noPartner($person->application));

        throw_unless(
            $person->application,
            DocumentGenerationFailed::missingData(static::class, 'Person is not linked with an application'),
        );

        return PrivacyDisclosure::forApplicationApplicant(
            $person->application,
            $person,
            $partner->Legal_Entity_Name_Text__c,
            $partner->Partner_ABN1__c,
            $partner->Full_Address__c ?? 'N/A',
            $partner->Partner_Phone__c ?? 'N/A'
        );
    }

    protected function createWithDataFromNodifi(Person $person): PrivacyDisclosure
    {
        throw_unless(
            $person->application && ($partner = $person->application->loan_writer?->defaultGroup),
            DocumentGenerationFailed::missingData(static::class, 'Application missing Loan Writer\'s default Group')
        );

        return PrivacyDisclosure::forApplicationApplicant(
            application: $person->application,
            applicant: $person,
            partnerLegalEntityName: $partner->name,
            partnerAbn: $partner->abn ?: 'N/A',
            partnerFullAddress: $partner->address ?: 'N/A',
            partnerPhone: $partner->phone ?: 'N/A'
        );
    }
}
