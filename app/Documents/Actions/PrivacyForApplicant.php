<?php

declare(strict_types=1);

namespace App\Documents\Actions;

use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\PrivacyDisclosure;
use App\Models\Application\Person;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;

class PrivacyForApplicant
{
    public function __invoke(Person $person): PrivacyDisclosure
    {
        $relationship = Relationship::firstWhere('Nodifi_Username__c', $person->application->owner?->username);

        $partner = Partner::find($relationship?->Partner__c);
        throw_if(is_null($partner), DocumentGenerationFailed::noPartner($person->application));

        return new PrivacyDisclosure(
            $person->application,
            $person,
            $partner->Legal_Entity_Name_Text__c,
            $partner->Partner_ABN1__c,
            $partner->Full_Address__c ?? 'N/A',
            $partner->Partner_Phone__c ?? 'N/A'
        );
    }
}
