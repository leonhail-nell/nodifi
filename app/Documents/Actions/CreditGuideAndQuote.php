<?php

declare(strict_types=1);

namespace App\Documents\Actions;

use App\Documents;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Models\Application\Person;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;

class CreditGuideAndQuote
{
    public function __invoke(Person $person): Documents\CreditGuideAndQuote
    {
        $relationship = Relationship::firstWhere('Nodifi_Username__c', $person->application->owner?->username);

        $partner = Partner::find($relationship?->Partner__c);
        throw_if(is_null($partner), DocumentGenerationFailed::noPartner($person->application));

        return new Documents\CreditGuideAndQuote(
            application: $person->application,
            applicant: $person,
            user: $relationship,
            partner: $partner,
        );
    }
}
