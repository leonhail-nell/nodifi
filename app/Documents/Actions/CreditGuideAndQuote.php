<?php

declare(strict_types=1);

namespace App\Documents\Actions;

use App\Documents;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Models\Application\Person;
use App\Models\Salesforce\Partner;
use App\Models\Salesforce\Relationship;
use RuntimeException;

class CreditGuideAndQuote
{
    public function __invoke(Person $person): Documents\CreditGuideAndQuote
    {
        throw_if(
            is_null($person->application->loan_writer),
            new RuntimeException("Application {$person->application->guid} has loan writer..")
        );

        $relationship = Relationship::findByNodifiUsername($person->application->loan_writer->username);

        throw_if(
            is_null($relationship),
            DocumentGenerationFailed::noAccount($person->application)
        );

        $partner = Partner::find($relationship->Partner__c);

        throw_if(
            is_null($partner),
            DocumentGenerationFailed::noPartner($person->application)
        );

        return new Documents\CreditGuideAndQuote(
            application: $person->application,
            applicant: $person,
            user: $relationship,
            partner: $partner,
        );
    }
}
